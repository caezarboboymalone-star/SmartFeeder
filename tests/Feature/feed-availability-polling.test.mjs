import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import vm from 'node:vm';

const bladePath = new URL('../../resources/views/feeding-schedules/index.blade.php', import.meta.url);
const blade = readFileSync(bladePath, 'utf8');
const pollingScript = [...blade.matchAll(/<script>([\s\S]*?)<\/script>/gi)]
    .map((match) => match[1])
    .find((script) => script.includes('refreshFeedAvailability'));

assert.ok(pollingScript, 'The Feeding Management availability polling script must exist.');

function reading(feedStatus, recordedAt = new Date().toISOString()) {
    return {
        ok: true,
        status: 200,
        json: async () => ({
            success: true,
            data: {
                feed_status: feedStatus,
                recorded_at: recordedAt,
            },
        }),
    };
}

function createPage(responses) {
    const elements = {
        feedAvailabilityBadge: { textContent: '', className: '' },
        feedAvailabilityExplanation: { textContent: '' },
        feedSensorLastUpdate: { textContent: '', dataset: { recordedAt: '' } },
        manualFeedButton: { disabled: true },
    };
    const requests = [];
    let poll;
    let pollInterval;
    let reloadCount = 0;

    const context = vm.createContext({
        document: {
            getElementById: (id) => elements[id] ?? null,
        },
        window: {
            setInterval: (callback, interval) => {
                poll = callback;
                pollInterval = interval;
                return 1;
            },
            location: {
                reload: () => { reloadCount += 1; },
            },
        },
        fetch: async (url, options) => {
            requests.push({ url, options });
            const response = responses.shift();

            if (response instanceof Error) {
                throw response;
            }

            return response;
        },
        Date,
        Intl,
        Number,
        String,
        Error,
    });

    vm.runInContext(pollingScript, context, { filename: 'feeding-management-inline.js' });

    return {
        elements,
        requests,
        get poll() { return poll; },
        pollInterval: () => pollInterval,
        reloadCount: () => reloadCount,
    };
}

async function settleInitialRequest() {
    await new Promise((resolve) => setImmediate(resolve));
}

test('live polling changes AVAILABLE to NO FEED and back without a page reload', async () => {
    const page = createPage([
        reading('DETECTED'),
        reading('NOT_DETECTED'),
        reading('DETECTED'),
    ]);

    await settleInitialRequest();
    assert.equal(page.elements.feedAvailabilityBadge.textContent, 'FEED AVAILABLE');
    assert.equal(page.elements.manualFeedButton.disabled, false);

    assert.equal(page.pollInterval(), 2500);
    assert.equal(page.requests[0].url, '/api/sensor-readings/latest');
    assert.equal(page.requests[0].options.method, 'GET');
    assert.equal(page.requests[0].options.cache, 'no-store');

    await page.poll();
    assert.equal(page.elements.feedAvailabilityBadge.textContent, 'NO FEED');
    assert.equal(page.elements.manualFeedButton.disabled, true);
    assert.match(page.elements.feedAvailabilityExplanation.textContent, /No feed is available/);

    await page.poll();
    assert.equal(page.elements.feedAvailabilityBadge.textContent, 'FEED AVAILABLE');
    assert.equal(page.elements.manualFeedButton.disabled, false);
    assert.equal(page.reloadCount(), 0);
});

test('stale, missing-timestamp, and invalid sensor values render UNVERIFIED and disable FEED NOW', async (t) => {
    const cases = [
        ['stale reading', reading('DETECTED', new Date(Date.now() - 61_000).toISOString())],
        ['missing timestamp', reading('DETECTED', '')],
        ['invalid state', reading('UNKNOWN')],
        ['no reading response', { ok: false, status: 404 }],
    ];

    for (const [name, response] of cases) {
        await t.test(name, async () => {
            const page = createPage([response]);
            await settleInitialRequest();

            assert.equal(page.elements.feedAvailabilityBadge.textContent, 'UNVERIFIED');
            assert.equal(page.elements.manualFeedButton.disabled, true);
        });
    }
});

test('network failure fails closed as UNVERIFIED and keeps FEED NOW disabled', async () => {
    const page = createPage([
        reading('DETECTED'),
        new Error('simulated network failure'),
    ]);

    await settleInitialRequest();
    const lastSuccessfulUpdate = page.elements.feedSensorLastUpdate.textContent;

    await page.poll();

    assert.equal(page.elements.feedAvailabilityBadge.textContent, 'UNVERIFIED');
    assert.equal(page.elements.manualFeedButton.disabled, true);
    assert.match(page.elements.feedAvailabilityExplanation.textContent, /request failed/);
    assert.equal(page.elements.feedSensorLastUpdate.textContent, lastSuccessfulUpdate);
    assert.equal(page.reloadCount(), 0);
});
