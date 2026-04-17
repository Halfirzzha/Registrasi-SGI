import http from "k6/http";
import { check } from "k6";
import { Counter, Rate } from "k6/metrics";

const BASE_URL = (__ENV.BASE_URL || "http://localhost:8000").replace(/\/$/, "");
const TURNSTILE_ENABLED = __ENV.TURNSTILE_ENABLED === "1";
const VALID_TURNSTILE_TOKEN =
    __ENV.TURNSTILE_VALID_TOKEN || "k6-turnstile-valid-token";
const INVALID_TURNSTILE_TOKEN =
    __ENV.TURNSTILE_INVALID_TOKEN || "k6-invalid-token";
const EXPECT_PUBLIC_RATE_LIMIT = __ENV.EXPECT_PUBLIC_RATE_LIMIT !== "0";
const BURST_REQUESTS = Number(__ENV.BURST_REQUESTS || "70");
const BURST_SOURCE_IP = __ENV.BURST_SOURCE_IP || "198.51.100.10";
const INCLUDE_UPLOAD_FIELDS = __ENV.INCLUDE_UPLOAD_FIELDS !== "0";
const REQUEST_TIMEOUT = __ENV.REQUEST_TIMEOUT || "15s";

const securityAssertionRate = new Rate("security_assertion_rate");
const securityCaseCount = new Counter("security_case_count");

function toNumber(value, fallback) {
    const parsed = Number(value);

    return Number.isFinite(parsed) ? parsed : fallback;
}

export const options = {
    scenarios: {
        security_suite: {
            executor: "shared-iterations",
            vus: toNumber(__ENV.VUS, 1),
            iterations: toNumber(__ENV.ITERATIONS, 1),
            maxDuration: __ENV.MAX_DURATION || "20m",
        },
    },
    thresholds: {
        security_assertion_rate: [
            `rate>${__ENV.MIN_SECURITY_ASSERTION_RATE || "0.99"}`,
        ],
    },
    insecureSkipTLSVerify: __ENV.INSECURE_TLS === "1",
};

function randomLetters(length) {
    const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    let out = "";

    for (let i = 0; i < length; i += 1) {
        out += chars[Math.floor(Math.random() * chars.length)];
    }

    return out;
}

function randomDigits(length) {
    const chars = "0123456789";
    let out = "";

    for (let i = 0; i < length; i += 1) {
        out += chars[Math.floor(Math.random() * chars.length)];
    }

    return out;
}

function randomPicPhone() {
    return `+62 8${randomDigits(2)}-${randomDigits(4)}-${randomDigits(4)}`;
}

function decodeHtmlEntities(value) {
    return value
        .replace(/&quot;/g, '"')
        .replace(/&#039;/g, "'")
        .replace(/&#x27;/gi, "'")
        .replace(/&amp;/g, "&")
        .replace(/&lt;/g, "<")
        .replace(/&gt;/g, ">");
}

function extractFirstGroup(body, pattern) {
    const match = body.match(pattern);

    if (!match || !match[1]) {
        return null;
    }

    return match[1];
}

function bootstrapSession(headers = {}) {
    const response = http.get(`${BASE_URL}/vendor-registration`, {
        tags: { endpoint: "security_bootstrap_page" },
        headers,
        timeout: REQUEST_TIMEOUT,
    });

    if (response.status !== 200 && response.status !== 429) {
        return {
            ok: false,
            status: response.status,
            error: "bootstrap page returned unexpected status",
        };
    }

    if (response.status === 429) {
        return {
            ok: false,
            status: 429,
            error: "bootstrap page rate-limited",
        };
    }

    const encodedSnapshot = extractFirstGroup(
        response.body,
        /wire:snapshot="([^"]+)"/,
    );
    const csrfToken = extractFirstGroup(response.body, /data-csrf="([^"]+)"/);

    if (!encodedSnapshot || !csrfToken) {
        return {
            ok: false,
            status: response.status,
            error: "missing snapshot or csrf token",
        };
    }

    return {
        ok: true,
        csrfToken,
        snapshot: decodeHtmlEntities(encodedSnapshot),
    };
}

function livewireUpdate(
    csrfToken,
    snapshot,
    updates,
    calls,
    endpointTag,
    csrfOverride,
    headers = {},
) {
    const payload = JSON.stringify({
        _token: csrfOverride || csrfToken,
        components: [
            {
                snapshot,
                updates,
                calls,
            },
        ],
    });

    const response = http.post(`${BASE_URL}/livewire/update`, payload, {
        headers: {
            Accept: "application/json",
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfOverride || csrfToken,
            "X-Livewire": "true",
            Referer: `${BASE_URL}/vendor-registration`,
            ...headers,
        },
        tags: { endpoint: endpointTag || "security_livewire_update" },
        timeout: REQUEST_TIMEOUT,
    });

    if (response.status !== 200) {
        return {
            ok: false,
            status: response.status,
            snapshot,
            error: "livewire update returned non-200",
            response,
        };
    }

    let parsed;

    try {
        parsed = response.json();
    } catch (_error) {
        return {
            ok: false,
            status: response.status,
            snapshot,
            error: "response json parsing failed",
            response,
        };
    }

    const component = parsed?.components?.[0];

    if (!component?.snapshot) {
        return {
            ok: false,
            status: response.status,
            snapshot,
            error: "missing component snapshot",
            response,
        };
    }

    return {
        ok: true,
        status: response.status,
        snapshot: component.snapshot,
        effects: component.effects || {},
        response,
    };
}

function dispatchNextStep(context, index, updates, endpointTag, headers = {}) {
    const result = livewireUpdate(
        context.csrfToken,
        context.snapshot,
        updates,
        [
            {
                path: "",
                method: "dispatchFormEvent",
                params: ["wizard::nextStep", "data", index],
            },
        ],
        endpointTag || `security_wizard_step_${index}`,
        undefined,
        headers,
    );

    if (!result.ok) {
        return result;
    }

    const dispatches = Array.isArray(result.effects.dispatches)
        ? result.effects.dispatches
        : [];
    const names = dispatches.map((item) => item.name);

    return {
        ...result,
        moved: names.includes("next-wizard-step"),
        validationError: names.includes("form-validation-error"),
        dispatchNames: names,
    };
}

function buildPicDetails(seed) {
    return {
        owner_executive: [
            {
                name: `Owner ${seed}`,
                phone: randomPicPhone(),
                email: `owner.${seed.toLowerCase()}@example.com`,
            },
        ],
        vendor_management: [
            {
                name: `Mgmt ${seed}`,
                phone: randomPicPhone(),
                email: `mgmt.${seed.toLowerCase()}@example.com`,
            },
        ],
        operational: [
            {
                name: `Ops ${seed}`,
                phone: randomPicPhone(),
                email: `ops.${seed.toLowerCase()}@example.com`,
            },
        ],
        proof_of_delivery: [
            {
                name: `Pod ${seed}`,
                phone: randomPicPhone(),
                email: `pod.${seed.toLowerCase()}@example.com`,
            },
        ],
        finance: [
            {
                name: `Fin ${seed}`,
                phone: randomPicPhone(),
                email: `fin.${seed.toLowerCase()}@example.com`,
            },
        ],
    };
}

function runWizardSubmission(optionsOverride = {}, headers = {}) {
    const config = {
        suffix: randomLetters(3),
        honeypot: null,
        forceFastSubmit: false,
        invalidVendorCode: false,
        consent: true,
        turnstileToken: TURNSTILE_ENABLED ? VALID_TURNSTILE_TOKEN : "",
        vendorNameOverride: null,
        ...optionsOverride,
    };

    const session = bootstrapSession(headers);

    if (!session.ok) {
        return {
            ok: false,
            stage: "bootstrap",
            error: session.error,
            status: session.status,
        };
    }

    const suffix = config.invalidVendorCode ? "A1!" : config.suffix;
    const email = `sec.${suffix.toLowerCase()}.${__VU}.${__ITER}.${Date.now()}@example.com`;
    const nowTs = Math.floor(Date.now() / 1000);
    const vendorName =
        config.vendorNameOverride || `PT SECURITY ${config.suffix}`;

    const sharedSecurityState = {
        "data.public_consent": config.consent,
        "data._turnstile_token": config.turnstileToken,
    };

    const stepPayloads = [
        {
            formLoadedAt: config.forceFastSubmit ? nowTs : nowTs - 15,
            "data.vendor_code_suffix": suffix,
            "data.vendor_name": vendorName,
            ...(config.honeypot ? { "data._hp_website": config.honeypot } : {}),
            ...sharedSecurityState,
        },
        {
            "data.phone": "(021) 8842344",
            "data.email": email,
            ...sharedSecurityState,
        },
        {
            "data.npwp_number": `1234567890${randomDigits(6)}`,
            ...(INCLUDE_UPLOAD_FIELDS
                ? {
                      "data.npwp_file_path": [
                          `backoffice/master-vendors/identity-legal/npwp/security-${config.suffix}-${__VU}-${__ITER}.pdf`,
                      ],
                  }
                : {}),
            ...sharedSecurityState,
        },
        {
            ...sharedSecurityState,
        },
        {
            "data.service_types": ["trucking"],
            "data.fleet_ownership": "campuran",
            "data.total_fleet_own": 2,
            "data.total_fleet_subcontractor": 1,
            "data.fleet_details": [
                { vehicle_type: "CDD", tonase: "8 ton", total_unit: 2 },
            ],
            ...sharedSecurityState,
        },
    ];

    let snapshot = session.snapshot;

    for (let i = 0; i <= 4; i += 1) {
        const stepResult = dispatchNextStep(
            { csrfToken: session.csrfToken, snapshot },
            i,
            stepPayloads[i],
            undefined,
            headers,
        );

        if (!stepResult.ok || !stepResult.moved) {
            return {
                ok: false,
                stage: `step_${i}`,
                status: stepResult.status,
                validationError: stepResult.validationError,
                dispatchNames: stepResult.dispatchNames,
                error: stepResult.error || "wizard step blocked",
            };
        }

        snapshot = stepResult.snapshot;
    }

    const submitResult = livewireUpdate(
        session.csrfToken,
        snapshot,
        {
            formLoadedAt: config.forceFastSubmit ? nowTs : nowTs - 15,
            "data.pic_details": buildPicDetails(config.suffix),
            ...sharedSecurityState,
        },
        [
            {
                path: "",
                method: "register",
                params: [],
            },
        ],
        "security_submit_register",
        undefined,
        headers,
    );

    if (!submitResult.ok) {
        return {
            ok: false,
            stage: "submit_request",
            status: submitResult.status,
            error: submitResult.error,
        };
    }

    const redirect =
        typeof submitResult.effects.redirect === "string"
            ? submitResult.effects.redirect
            : null;

    return {
        ok: true,
        stage: "submit_response",
        redirect,
    };
}

function recordSecurityAssertion(name, condition, detail) {
    securityCaseCount.add(1);
    securityAssertionRate.add(condition);

    check(
        { condition },
        {
            [name]: (payload) => payload.condition,
        },
    );

    if (!condition && __ENV.DEBUG === "1") {
        console.log(`[security-failed] ${name}: ${detail}`);
    }
}

function testSecurityHeadersPresent() {
    const response = http.get(`${BASE_URL}/vendor-registration`, {
        tags: { endpoint: "security_headers_check" },
        timeout: REQUEST_TIMEOUT,
    });

    const hasHeaders =
        response.status === 200 &&
        !!response.headers["X-Frame-Options"] &&
        !!response.headers["X-Content-Type-Options"] &&
        !!response.headers["Content-Security-Policy"] &&
        !!response.headers["Referrer-Policy"];

    recordSecurityAssertion(
        "security: baseline security headers are present",
        hasHeaders,
        `status=${response.status}`,
    );
}

function testInvalidCsrfRejected() {
    const session = bootstrapSession();

    if (!session.ok) {
        recordSecurityAssertion(
            "security: bootstrap for csrf case succeeded",
            false,
            session.error || "bootstrap failed",
        );
        return;
    }

    const response = http.post(
        `${BASE_URL}/livewire/update`,
        JSON.stringify({
            _token: "invalid-csrf-token",
            components: [
                {
                    snapshot: session.snapshot,
                    updates: {},
                    calls: [],
                },
            ],
        }),
        {
            headers: {
                Accept: "application/json",
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "invalid-csrf-token",
                "X-Livewire": "true",
                Referer: `${BASE_URL}/vendor-registration`,
            },
            tags: { endpoint: "security_invalid_csrf" },
            timeout: REQUEST_TIMEOUT,
        },
    );

    recordSecurityAssertion(
        "security: invalid csrf returns 419",
        response.status === 419,
        `expected 419, got ${response.status}`,
    );
}

function testVendorCodeValidationBlocksMalformedInput() {
    const session = bootstrapSession();

    if (!session.ok) {
        recordSecurityAssertion(
            "security: bootstrap for invalid code case succeeded",
            false,
            session.error || "bootstrap failed",
        );
        return;
    }

    const step = dispatchNextStep(
        { csrfToken: session.csrfToken, snapshot: session.snapshot },
        0,
        {
            formLoadedAt: Math.floor(Date.now() / 1000) - 20,
            "data.vendor_code_suffix": "A1!",
            "data.vendor_name": "PT MALFORMED CODE",
            "data.public_consent": true,
            "data._turnstile_token": TURNSTILE_ENABLED
                ? VALID_TURNSTILE_TOKEN
                : "",
        },
        "security_invalid_vendor_code",
    );

    recordSecurityAssertion(
        "security: malformed vendor code blocked by validation",
        step.ok && step.validationError === true,
        step.error || `dispatches=${(step.dispatchNames || []).join(",")}`,
    );
}

function testConsentTamperingRejected() {
    const result = runWizardSubmission({ consent: false });
    const blockedOrRejected = !result.ok || !result.redirect;

    recordSecurityAssertion(
        "security: consent tampering does not redirect success",
        blockedOrRejected,
        result.error || `redirect=${result.redirect || "null"}`,
    );
}

function testTurnstileTamperingRejectedWhenEnabled() {
    if (!TURNSTILE_ENABLED) {
        recordSecurityAssertion(
            "security: turnstile tampering check skipped when disabled",
            true,
            "turnstile disabled",
        );

        return;
    }

    const result = runWizardSubmission({
        turnstileToken: INVALID_TURNSTILE_TOKEN,
    });
    const blockedOrRejected = !result.ok || !result.redirect;

    recordSecurityAssertion(
        "security: invalid turnstile token does not redirect success",
        blockedOrRejected,
        result.error || `redirect=${result.redirect || "null"}`,
    );
}

function testHoneypotSilentlyRejectsBotSubmission() {
    const result = runWizardSubmission({
        honeypot: "https://bot.example",
        forceFastSubmit: false,
    });
    const blockedOrRejected = !result.ok || !result.redirect;

    recordSecurityAssertion(
        "security: honeypot submission does not redirect success",
        blockedOrRejected,
        result.error || `redirect=${result.redirect || "null"}`,
    );
}

function testTooFastSubmissionRejected() {
    const result = runWizardSubmission({ forceFastSubmit: true });
    const blockedOrRejected = !result.ok || !result.redirect;

    recordSecurityAssertion(
        "security: too-fast submission does not redirect success",
        blockedOrRejected,
        result.error || `redirect=${result.redirect || "null"}`,
    );
}

function testSqlInjectionPayloadDoesNotBreakFlow() {
    const result = runWizardSubmission({
        vendorNameOverride: "PT SGI ' OR 1=1 --",
    });

    const noServerCrash =
        result.ok ||
        (result.status !== 500 &&
            result.status !== 502 &&
            result.status !== 503);

    recordSecurityAssertion(
        "security: SQLi payload simulation does not trigger server error",
        noServerCrash,
        result.error || `status=${result.status || "n/a"}`,
    );
}

function testPublicRouteBurstRateLimitAndStability() {
    let status429 = 0;
    let status5xx = 0;

    for (let i = 0; i < BURST_REQUESTS; i += 1) {
        const headers = BURST_SOURCE_IP
            ? {
                  "X-Forwarded-For": BURST_SOURCE_IP,
              }
            : {};

        const response = http.get(`${BASE_URL}/vendor-registration`, {
            tags: { endpoint: "security_public_burst" },
            headers,
            timeout: REQUEST_TIMEOUT,
        });

        if (response.status === 429) {
            status429 += 1;
        }

        if (response.status >= 500) {
            status5xx += 1;
        }
    }

    const stableUnderBurst = status5xx === 0;
    const limiterResponded = status429 > 0;

    recordSecurityAssertion(
        "security: burst/ddos simulation keeps server stable",
        stableUnderBurst,
        `5xx count=${status5xx}`,
    );

    recordSecurityAssertion(
        "security: public rate limiter reacts under burst",
        EXPECT_PUBLIC_RATE_LIMIT ? limiterResponded : true,
        `429 count=${status429}`,
    );
}

function testLivewireEndpointMethodAbuse() {
    const response = http.get(`${BASE_URL}/livewire/update`, {
        tags: { endpoint: "security_livewire_method_abuse" },
        timeout: REQUEST_TIMEOUT,
    });

    recordSecurityAssertion(
        "security: GET /livewire/update is rejected",
        response.status === 405,
        `expected 405, got ${response.status}`,
    );
}

export default function () {
    testSecurityHeadersPresent();
    testInvalidCsrfRejected();
    testVendorCodeValidationBlocksMalformedInput();
    testConsentTamperingRejected();
    testTurnstileTamperingRejectedWhenEnabled();
    testHoneypotSilentlyRejectsBotSubmission();
    testTooFastSubmissionRejected();
    testSqlInjectionPayloadDoesNotBreakFlow();
    testPublicRouteBurstRateLimitAndStability();
    testLivewireEndpointMethodAbuse();
}
