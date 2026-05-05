import './bootstrap';

const normalizeEventName = (value) => value || 'interaction';

const sendAnalyticsEvent = (eventName, label, target) => {
    const payload = {
        event_category: target?.tagName?.toLowerCase() || 'element',
        event_label: label || target?.textContent?.trim()?.slice(0, 80) || eventName,
    };

    if (typeof window.gtag === 'function') {
        window.gtag('event', eventName, payload);
    }

    if (typeof window.fbq === 'function') {
        window.fbq('trackCustom', eventName, {
            label: payload.event_label,
            category: payload.event_category,
        });
    }

    window.dispatchEvent(new CustomEvent('agency:analytics', {
        detail: { event: eventName, ...payload },
    }));
};

document.addEventListener('click', (event) => {
    const target = event.target.closest('[data-event]');

    if (! target || target.tagName.toLowerCase() === 'form') {
        return;
    }

    sendAnalyticsEvent(
        normalizeEventName(target.dataset.event),
        target.dataset.label,
        target,
    );
});

document.addEventListener('submit', (event) => {
    const target = event.target.closest('form[data-event]');

    if (! target) {
        return;
    }

    sendAnalyticsEvent(
        normalizeEventName(target.dataset.event),
        target.dataset.label,
        target,
    );
});
