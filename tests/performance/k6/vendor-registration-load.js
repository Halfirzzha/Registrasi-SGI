import http from "k6/http";
import { check, sleep } from "k6";
import { Counter, Rate, Trend } from "k6/metrics";

const BASE_URL = (__ENV.BASE_URL || "http://localhost:8000").replace(/\/$/, "");
const FLOW_MODE = (__ENV.FLOW_MODE || "full_submit").toLowerCase();
const THINK_TIME_SECONDS = Number(__ENV.THINK_TIME_SECONDS || "0");
const REQUIRE_CONSENT = __ENV.REQUIRE_CONSENT !== "0";
const TURNSTILE_ENABLED = __ENV.TURNSTILE_ENABLED === "1";
const TURNSTILE_TOKEN = __ENV.TURNSTILE_TOKEN || "k6-turnstile-token";
const INCLUDE_UPLOAD_FIELDS = __ENV.INCLUDE_UPLOAD_FIELDS !== "0";
const REQUEST_TIMEOUT = __ENV.REQUEST_TIMEOUT || "15s";

const PROFILE_ALIAS = {
    smoke: "smoke",
    load: "load",
    stress: "stress",
    spike: "spike10k",
    spike10k: "spike10k",
    soak: "soak",
};

const SELECTED_PROFILE =
    PROFILE_ALIAS[(__ENV.PROFILE || "smoke").toLowerCase()] || "smoke";

const flowSuccessRate = new Rate("flow_success_rate");
const stepAdvanceRate = new Rate("wizard_step_advance_rate");
const validationErrorRate = new Rate("wizard_validation_error_rate");
const flowRejectedRate = new Rate("flow_rejected_rate");
const livewireRequestCount = new Counter("livewire_request_count");
const wizardFlowDuration = new Trend("wizard_flow_duration", true);

function toNumber(value, fallback) {
    const parsed = Number(value);

    return Number.isFinite(parsed) ? parsed : fallback;
}

function toDuration(value, fallback) {
    if (typeof value !== "string") {
        return fallback;
    }

    const normalized = value.trim();

    return normalized === "" ? fallback : normalized;
}

function getScenario(profile) {
    if (profile === "smoke") {
        return {
            executor: "per-vu-iterations",
            vus: toNumber(__ENV.VUS, 2),
            iterations: toNumber(__ENV.ITERATIONS, 4),
            maxDuration: __ENV.MAX_DURATION || "10m",
        };
    }

    if (profile === "load") {
        return {
            executor: "ramping-vus",
            startVUs: toNumber(__ENV.LOAD_START_VUS, 0),
            gracefulRampDown: toDuration(__ENV.LOAD_GRACEFUL_RAMP_DOWN, "45s"),
            stages: [
                {
                    duration: toDuration(__ENV.LOAD_STAGE_1_DURATION, "2m"),
                    target: toNumber(__ENV.LOAD_STAGE_1_TARGET, 200),
                },
                {
                    duration: toDuration(__ENV.LOAD_STAGE_2_DURATION, "6m"),
                    target: toNumber(__ENV.LOAD_STAGE_2_TARGET, 500),
                },
                {
                    duration: toDuration(__ENV.LOAD_STAGE_3_DURATION, "2m"),
                    target: toNumber(__ENV.LOAD_STAGE_3_TARGET, 200),
                },
                {
                    duration: toDuration(__ENV.LOAD_STAGE_4_DURATION, "1m"),
                    target: toNumber(__ENV.LOAD_STAGE_4_TARGET, 0),
                },
            ],
        };
    }

    if (profile === "stress") {
        return {
            executor: "ramping-vus",
            startVUs: toNumber(__ENV.STRESS_START_VUS, 0),
            gracefulRampDown: toDuration(
                __ENV.STRESS_GRACEFUL_RAMP_DOWN,
                "60s",
            ),
            stages: [
                {
                    duration: toDuration(__ENV.STRESS_STAGE_1_DURATION, "2m"),
                    target: toNumber(__ENV.STRESS_STAGE_1_TARGET, 1000),
                },
                {
                    duration: toDuration(__ENV.STRESS_STAGE_2_DURATION, "4m"),
                    target: toNumber(__ENV.STRESS_STAGE_2_TARGET, 4000),
                },
                {
                    duration: toDuration(__ENV.STRESS_STAGE_3_DURATION, "2m"),
                    target: toNumber(__ENV.STRESS_STAGE_3_TARGET, 7000),
                },
                {
                    duration: toDuration(__ENV.STRESS_STAGE_4_DURATION, "90s"),
                    target: toNumber(__ENV.STRESS_STAGE_4_TARGET, 10000),
                },
                {
                    duration: toDuration(__ENV.STRESS_STAGE_5_DURATION, "1m"),
                    target: toNumber(__ENV.STRESS_STAGE_5_TARGET, 0),
                },
            ],
        };
    }

    if (profile === "soak") {
        return {
            executor: "ramping-vus",
            startVUs: toNumber(__ENV.SOAK_START_VUS, 0),
            gracefulRampDown: toDuration(__ENV.SOAK_GRACEFUL_RAMP_DOWN, "2m"),
            stages: [
                {
                    duration: toDuration(__ENV.SOAK_STAGE_1_DURATION, "5m"),
                    target: toNumber(__ENV.SOAK_STAGE_1_TARGET, 1500),
                },
                {
                    duration: toDuration(__ENV.SOAK_STAGE_2_DURATION, "45m"),
                    target: toNumber(__ENV.SOAK_STAGE_2_TARGET, 1500),
                },
                {
                    duration: toDuration(__ENV.SOAK_STAGE_3_DURATION, "5m"),
                    target: toNumber(__ENV.SOAK_STAGE_3_TARGET, 0),
                },
            ],
        };
    }

    return {
        executor: "ramping-vus",
        startVUs: toNumber(__ENV.SPIKE_START_VUS, 0),
        gracefulRampDown: toDuration(__ENV.SPIKE_GRACEFUL_RAMP_DOWN, "30s"),
        stages: [
            {
                duration: toDuration(__ENV.SPIKE_STAGE_1_DURATION, "30s"),
                target: toNumber(__ENV.SPIKE_STAGE_1_TARGET, 500),
            },
            {
                duration: toDuration(__ENV.SPIKE_STAGE_2_DURATION, "60s"),
                target: toNumber(__ENV.SPIKE_STAGE_2_TARGET, 10000),
            },
            {
                duration: toDuration(__ENV.SPIKE_STAGE_3_DURATION, "2m"),
                target: toNumber(__ENV.SPIKE_STAGE_3_TARGET, 10000),
            },
            {
                duration: toDuration(__ENV.SPIKE_STAGE_4_DURATION, "45s"),
                target: toNumber(__ENV.SPIKE_STAGE_4_TARGET, 800),
            },
            {
                duration: toDuration(__ENV.SPIKE_STAGE_5_DURATION, "30s"),
                target: toNumber(__ENV.SPIKE_STAGE_5_TARGET, 0),
            },
        ],
    };
}

export const options = {
    scenarios: {
        [SELECTED_PROFILE]: getScenario(SELECTED_PROFILE),
    },
    thresholds: {
        http_req_failed: [`rate<${__ENV.MAX_ERROR_RATE || "0.005"}`],
        http_req_duration: [`p(95)<${__ENV.P95_MS || "800"}`],
        flow_success_rate: [`rate>${__ENV.MIN_FLOW_SUCCESS_RATE || "0.95"}`],
        wizard_flow_duration: [`p(95)<${__ENV.FLOW_P95_MS || "5000"}`],
    },
    summaryTrendStats: ["avg", "min", "med", "p(90)", "p(95)", "p(99)", "max"],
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
    const prefix2 = randomDigits(2);
    const partA = randomDigits(4);
    const partB = randomDigits(4);

    return `+62 8${prefix2}-${partA}-${partB}`;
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

function bootstrapSession() {
    const response = http.get(`${BASE_URL}/vendor-registration`, {
        tags: { endpoint: "vendor_registration_page" },
        timeout: REQUEST_TIMEOUT,
    });

    const ok = check(response, {
        "GET /vendor-registration returns 200": (res) => res.status === 200,
    });

    if (!ok) {
        return { ok: false, error: `GET status ${response.status}` };
    }

    const encodedSnapshot = extractFirstGroup(
        response.body,
        /wire:snapshot="([^"]+)"/,
    );
    const csrfToken = extractFirstGroup(response.body, /data-csrf="([^"]+)"/);

    if (!encodedSnapshot || !csrfToken) {
        return { ok: false, error: "missing snapshot or csrf marker" };
    }

    return {
        ok: true,
        csrfToken,
        snapshot: decodeHtmlEntities(encodedSnapshot),
    };
}

function livewireUpdate(csrfToken, snapshot, updates, calls, endpointTag) {
    livewireRequestCount.add(1);

    const payload = JSON.stringify({
        _token: csrfToken,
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
            "X-CSRF-TOKEN": csrfToken,
            "X-Livewire": "true",
            Referer: `${BASE_URL}/vendor-registration`,
        },
        tags: { endpoint: endpointTag || "livewire_update" },
        timeout: REQUEST_TIMEOUT,
    });

    if (response.status !== 200) {
        return {
            ok: false,
            status: response.status,
            snapshot,
            error: "livewire update returned non-200",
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
            error: "livewire response is not valid json",
        };
    }

    const component = parsed?.components?.[0];

    if (!component?.snapshot) {
        return {
            ok: false,
            status: response.status,
            snapshot,
            error: "missing component snapshot in response",
        };
    }

    return {
        ok: true,
        status: response.status,
        snapshot: component.snapshot,
        effects: component.effects || {},
    };
}

function dispatchNextStep(context, index, updates) {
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
        `wizard_step_${index}`,
    );

    if (!result.ok) {
        return result;
    }

    const dispatches = Array.isArray(result.effects.dispatches)
        ? result.effects.dispatches
        : [];
    const names = dispatches.map((item) => item.name);
    const moved = names.includes("next-wizard-step");
    const validationError = names.includes("form-validation-error");

    stepAdvanceRate.add(moved);
    validationErrorRate.add(validationError);

    return {
        ...result,
        moved,
        validationError,
    };
}

function buildPicDetails(suffix) {
    return {
        owner_executive: [
            {
                name: `Owner ${suffix}`,
                phone: randomPicPhone(),
                email: `owner.${suffix.toLowerCase()}@example.com`,
            },
        ],
        vendor_management: [
            {
                name: `Mgmt ${suffix}`,
                phone: randomPicPhone(),
                email: `mgmt.${suffix.toLowerCase()}@example.com`,
            },
        ],
        operational: [
            {
                name: `Ops ${suffix}`,
                phone: randomPicPhone(),
                email: `ops.${suffix.toLowerCase()}@example.com`,
            },
        ],
        proof_of_delivery: [
            {
                name: `Pod ${suffix}`,
                phone: randomPicPhone(),
                email: `pod.${suffix.toLowerCase()}@example.com`,
            },
        ],
        finance: [
            {
                name: `Fin ${suffix}`,
                phone: randomPicPhone(),
                email: `fin.${suffix.toLowerCase()}@example.com`,
            },
        ],
    };
}

function runVendorRegistrationFlow(shouldSubmit) {
    const startedAt = Date.now();
    const session = bootstrapSession();

    if (!session.ok) {
        flowSuccessRate.add(false);
        flowRejectedRate.add(true);

        return { ok: false, stage: "bootstrap", error: session.error };
    }

    const suffix = randomLetters(3);
    const email = `k6.${suffix.toLowerCase()}.${__VU}.${__ITER}.${Date.now()}@example.com`;
    const sharedSecurityState = {
        "data.public_consent": REQUIRE_CONSENT,
        "data._turnstile_token": TURNSTILE_ENABLED ? TURNSTILE_TOKEN : "",
    };

    const legalStepPayload = {
        "data.npwp_number": `1234567890${randomDigits(6)}`,
    };

    if (INCLUDE_UPLOAD_FIELDS) {
        legalStepPayload["data.npwp_file_path"] = [
            `backoffice/master-vendors/identity-legal/npwp/k6-${suffix}-${__VU}-${__ITER}.pdf`,
        ];
    }

    const stepPayloads = [
        {
            formLoadedAt: Math.floor(Date.now() / 1000) - 12,
            "data.vendor_code_suffix": suffix,
            "data.vendor_name": `PT LOAD TEST ${suffix}`,
            ...sharedSecurityState,
        },
        {
            "data.phone": "(021) 8842344",
            "data.email": email,
            ...sharedSecurityState,
        },
        {
            ...legalStepPayload,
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
                {
                    vehicle_type: "CDD",
                    tonase: "8 ton",
                    total_unit: 2,
                },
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
        );

        if (!stepResult.ok || !stepResult.moved) {
            flowSuccessRate.add(false);
            flowRejectedRate.add(true);
            wizardFlowDuration.add(Date.now() - startedAt);

            return {
                ok: false,
                stage: `step_${i}`,
                error: stepResult.error || "wizard did not advance",
                status: stepResult.status,
            };
        }

        snapshot = stepResult.snapshot;
    }

    if (!shouldSubmit) {
        flowSuccessRate.add(true);
        flowRejectedRate.add(false);
        wizardFlowDuration.add(Date.now() - startedAt);

        return { ok: true, stage: "wizard_only" };
    }

    const submitResult = livewireUpdate(
        session.csrfToken,
        snapshot,
        {
            "data.pic_details": buildPicDetails(suffix),
            ...sharedSecurityState,
        },
        [
            {
                path: "",
                method: "register",
                params: [],
            },
        ],
        "wizard_submit_register",
    );

    if (!submitResult.ok) {
        flowSuccessRate.add(false);
        flowRejectedRate.add(true);
        wizardFlowDuration.add(Date.now() - startedAt);

        return {
            ok: false,
            stage: "submit_request",
            error: submitResult.error,
            status: submitResult.status,
        };
    }

    const redirect =
        typeof submitResult.effects.redirect === "string"
            ? submitResult.effects.redirect
            : null;
    const success =
        !!redirect && redirect.includes("/vendor-registration/success");

    flowSuccessRate.add(success);
    flowRejectedRate.add(!success);
    wizardFlowDuration.add(Date.now() - startedAt);

    return {
        ok: success,
        stage: "submit_response",
        redirect,
    };
}

export default function () {
    const shouldSubmit = FLOW_MODE !== "wizard_only";
    const result = runVendorRegistrationFlow(shouldSubmit);

    check(result, {
        "wizard flow completed": (value) => value.ok,
    });

    if (!result.ok && __ENV.DEBUG === "1") {
        console.log(
            `[flow-failed] stage=${result.stage} status=${result.status || "n/a"} error=${result.error || "unknown"}`,
        );
    }

    if (THINK_TIME_SECONDS > 0) {
        sleep(THINK_TIME_SECONDS);
    }
}
