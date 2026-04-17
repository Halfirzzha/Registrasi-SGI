# Vendor Registration Performance and Security Test Pack

This folder contains K6 scripts for high-concurrency performance testing and OWASP-style security checks for the public vendor registration flow.

## Scripts

- `k6/vendor-registration-load.js`
    - Simulates real Livewire wizard traffic (`/vendor-registration` + `/livewire/update`)
    - Supports profile-based runs: `smoke`, `load`, `stress`, `spike10k`, `soak`
        - Supports flow mode:
            - `FLOW_MODE=wizard_only`: runs through all wizard steps without final submit
            - `FLOW_MODE=full_submit`: runs wizard + final `register` call
    - Supports consent and Turnstile payload simulation:
        - `REQUIRE_CONSENT` (default `1`)
        - `TURNSTILE_ENABLED` + `TURNSTILE_TOKEN`

- `k6/vendor-registration-security.js`
    - Security regression checks for:
        - invalid CSRF token rejection
        - malformed vendor code validation
    - consent tampering rejection
    - optional Turnstile tampering rejection
        - honeypot anti-bot defense
        - fast-submit timing defense
    - security headers baseline
    - burst / DDoS-style probe + rate limiter reaction
    - SQL injection payload stability
        - HTTP method abuse on `/livewire/update`

## Prerequisites

1. Application is running and reachable.
2. K6 is installed (`k6 version`).
3. For reliable load results, disable debug mode (`APP_DEBUG=false`) and run queue workers.

## Quick Commands

### Smoke test (safe baseline)

```bash
k6 run tests/performance/k6/vendor-registration-load.js \
  -e BASE_URL=http://localhost:8000 \
  -e PROFILE=smoke \
  -e FLOW_MODE=full_submit
```

### Load profile

```bash
k6 run tests/performance/k6/vendor-registration-load.js \
  -e BASE_URL=http://localhost:8000 \
  -e PROFILE=load \
  -e FLOW_MODE=full_submit
```

### Stress profile

```bash
k6 run tests/performance/k6/vendor-registration-load.js \
  -e BASE_URL=http://localhost:8000 \
  -e PROFILE=stress \
  -e FLOW_MODE=wizard_only
```

### 10,000 concurrent spike profile

```bash
k6 run tests/performance/k6/vendor-registration-load.js \
  -e BASE_URL=http://localhost:8000 \
  -e PROFILE=spike10k \
  -e FLOW_MODE=wizard_only \
  -e SPIKE_STAGE_2_TARGET=10000 \
  -e SPIKE_STAGE_3_TARGET=10000 \
  -e REQUIRE_CONSENT=1 \
  -e TURNSTILE_ENABLED=1 \
  -e TURNSTILE_TOKEN=k6-turnstile-valid-token \
  -e P95_MS=800 \
  -e MAX_ERROR_RATE=0.005
```

### 10,000 aggressive stress profile (full submit)

```bash
k6 run tests/performance/k6/vendor-registration-load.js \
  -e BASE_URL=http://localhost:8000 \
  -e PROFILE=stress \
  -e FLOW_MODE=full_submit \
  -e STRESS_STAGE_4_TARGET=10000 \
  -e REQUIRE_CONSENT=1 \
  -e TURNSTILE_ENABLED=1 \
  -e TURNSTILE_TOKEN=k6-turnstile-valid-token \
  -e P95_MS=800 \
  -e MAX_ERROR_RATE=0.005
```

### Soak profile

```bash
k6 run tests/performance/k6/vendor-registration-load.js \
  -e BASE_URL=http://localhost:8000 \
  -e PROFILE=soak \
  -e FLOW_MODE=full_submit \
  -e SOAK_STAGE_2_DURATION=45m \
  -e SOAK_STAGE_2_TARGET=1500
```

### Security test suite

```bash
k6 run tests/performance/k6/vendor-registration-security.js \
  -e BASE_URL=http://localhost:8000 \
  -e TURNSTILE_ENABLED=0
```

## Thresholds and SLO Defaults

Load script default thresholds:

- `http_req_failed < 0.5%`
- `http_req_duration p(95) < 800 ms`
- `flow_success_rate > 95%`

Override with environment variables:

- `MAX_ERROR_RATE`
- `P95_MS`
- `MIN_FLOW_SUCCESS_RATE`

## Rate Limiter Tuning for Dedicated Benchmark Windows

The app now supports limiter tuning from environment variables:

- `BACKOFFICE_RATE_LIMIT_PER_MINUTE`
- `PUBLIC_VENDOR_RATE_LIMIT_PER_MINUTE`
- `HEALTH_RATE_LIMIT_PER_MINUTE`
- `HORIZON_QUEUES` (ensure `notifications` is included)

Side-effects controls during benchmark windows:

- `VENDOR_SIDE_EFFECTS_ENABLED`
- `VENDOR_DATABASE_NOTIFICATION_ENABLED`
- `VENDOR_DATABASE_NOTIFICATION_ACTIVE_ONLY`
- `VENDOR_SIDE_EFFECTS_CHUNK_SIZE`

Turnstile controls:

- `TURNSTILE_ENABLED`
- `TURNSTILE_TEST_MODE` (local QA only)
- `TURNSTILE_TEST_TOKEN`
- `TURNSTILE_SITE_KEY`
- `TURNSTILE_SECRET_KEY`
- `TURNSTILE_VERIFY_URL`

Example benchmark-only override:

```bash
PUBLIC_VENDOR_RATE_LIMIT_PER_MINUTE=5000
```

Use high limits only in controlled benchmarking environments.

## Notes

- The load script uses realistic Livewire payloads including wizard step transitions.
- File-upload-required fields are represented using storage path arrays (same pattern produced by the form state).
- `FLOW_MODE=wizard_only` is recommended for very large spikes (for example 10k VU) to focus on wizard and Livewire transport bottlenecks before database write amplification.
