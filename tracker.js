
(function () {
    'use strict';

    const script = document.currentScript;

    if (!script) {
        return;
    }

    const trackingKey = script.getAttribute('data-key');

    if (!trackingKey) {
        console.error('Adentra: Missing tracking key.');
        return;
    }

    const API_ENDPOINT = 'http://localhost/adentra-app/api/track.php';

    const VISITOR_KEY = 'adentra_visitor_id';
    const SESSION_KEY = 'adentra_session_id';

    function generateId() {
        if (window.crypto && window.crypto.randomUUID) {
            return window.crypto.randomUUID();
        }

        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
            const r = Math.random() * 16 | 0;
            const v = c === 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    }

    function getStoredId(key) {
        try {
            let value = localStorage.getItem(key);

            if (!value) {
                value = generateId();
                localStorage.setItem(key, value);
            }

            return value;
        } catch (error) {
            return generateId();
        }
    }

    function getTrackingData() {
        const params = new URLSearchParams(window.location.search);

        return {
            tracking_key: trackingKey,
            visitor_id: getStoredId(VISITOR_KEY),
            session_id: getStoredId(SESSION_KEY),

            page_url: window.location.href,
            page_title: document.title,
            referrer: document.referrer || '',

            utm_source: params.get('utm_source') || '',
            utm_medium: params.get('utm_medium') || '',
            utm_campaign: params.get('utm_campaign') || '',
            utm_term: params.get('utm_term') || '',
            utm_content: params.get('utm_content') || '',

            click_id:
                params.get('gclid') ||
                params.get('fbclid') ||
                params.get('msclkid') ||
                params.get('ttclid') ||
                '',

            timestamp: new Date().toISOString()
        };
    }

    async function trackPageView() {
        try {
            const response = await fetch(API_ENDPOINT, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(getTrackingData()),
                keepalive: true
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                console.warn('Adentra tracking:', result.message);
                return;
            }

            console.log('Adentra: Page view recorded successfully.');

        } catch (error) {
            console.error('Adentra: Tracking request failed.', error);
        }
    }

    trackPageView();

})();
