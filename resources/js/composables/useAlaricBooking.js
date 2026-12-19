import { usePage } from '@inertiajs/vue3';

const TRACKING_PARAMS = [
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'utm_content',
    'utm_term',
    'gclid',
    'fbclid',
];

/**
 * Push a structured event to Google Tag Manager's dataLayer.
 *
 * @param {string} eventName
 * @param {Record<string, any>} payload
 */
export function pushDataLayer(eventName, payload = {}) {
    if (typeof window === 'undefined') return;
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
        event: eventName,
        ...payload,
    });
}

/**
 * Composable for Alaric Booking Engine integration with UTM pass-through
 * and GTM DataLayer tracking.
 */
export function useAlaricBooking() {
    const page = usePage();

    const getAlaricUrls = () => {
        const alaric = page.props?.alaric || {};
        const liveUrl = 'https://booking.vijeboutiqueresort.com/rates/index';
        const isPlaceholder = (url) => !url || url.includes('example.com') || url.includes('booking.com/hotel');
        return {
            bookingUrl: isPlaceholder(alaric.booking_url) ? liveUrl : alaric.booking_url,
            modifyUrl: isPlaceholder(alaric.modify_url) ? liveUrl : alaric.modify_url,
            propertyId: alaric.property_id || 'VBRH',
        };
    };

    const formatDateDmy = (isoDate) => {
        if (!isoDate || typeof isoDate !== 'string') return '';
        const parts = isoDate.split('-');
        if (parts.length !== 3) return isoDate;
        return `${parts[2]}-${parts[1]}-${parts[0]}`;
    };

    /**
     * Submit reservation search via POST to Alaric Booking Engine (BookingForm[...] format).
     */
    const submitAlaricPost = ({ checkIn, checkOut, adults = 2, offerCode = '', hotelCode = null } = {}) => {
        if (typeof document === 'undefined') return;
        const { bookingUrl, propertyId } = getAlaricUrls();
        const currentParams = new URLSearchParams(window.location.search);

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = bookingUrl;
        form.target = '_blank';
        form.style.display = 'none';

        const fields = {
            'BookingForm[hotel]': hotelCode || propertyId,
            'BookingForm[checkin]': formatDateDmy(checkIn),
            'BookingForm[checkout]': formatDateDmy(checkOut),
            'BookingForm[adults]': String(adults),
            'BookingForm[offer_code]': offerCode ? String(offerCode).trim() : '',
            'BookingForm[utm_source]': currentParams.get('utm_source') || 'vije_website',
            'BookingForm[utm_source_session_id]': currentParams.get('gclid') || currentParams.get('fbclid') || '',
        };

        Object.entries(fields).forEach(([name, value]) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    };

    /**
     * Build Alaric URL with preserved UTM / click-ID query parameters.
     */
    const buildAlaricUrl = (baseUrl, extraParams = {}) => {
        try {
            const url = new URL(baseUrl);
            if (typeof window !== 'undefined') {
                const currentParams = new URLSearchParams(window.location.search);
                TRACKING_PARAMS.forEach((key) => {
                    const val = currentParams.get(key);
                    if (val) {
                        url.searchParams.set(key, val);
                    }
                });
            }
            Object.entries(extraParams).forEach(([key, value]) => {
                if (value !== undefined && value !== null && value !== '') {
                    url.searchParams.set(key, String(value));
                }
            });
            return url.toString();
        } catch {
            return baseUrl;
        }
    };

    const getBookingHref = (extraParams = {}) => {
        return buildAlaricUrl(getAlaricUrls().bookingUrl, extraParams);
    };

    const getRoomSearchHref = (extraParams) => {
        const { bookingUrl, propertyId } = getAlaricUrls();
        // Alaric's legacy rates/index GET redirects without the selected dates.
        const offersUrl = bookingUrl.replace(/\/rates\/index\/?(?=[?#]|$)/, '/offers');
        return buildAlaricUrl(offersUrl, { hotel: propertyId, ...extraParams });
    };

    const getModifyHref = (extraParams = {}) => {
        return buildAlaricUrl(getAlaricUrls().modifyUrl, extraParams);
    };

    const trackBookNow = (sourcePage = 'unknown', roomName = null, extra = {}) => {
        const currentParams = typeof window !== 'undefined'
            ? new URLSearchParams(window.location.search)
            : new URLSearchParams();

        const payload = {
            source_page: sourcePage,
            room_name: roomName,
            utm_source: currentParams.get('utm_source') || null,
            utm_medium: currentParams.get('utm_medium') || null,
            utm_campaign: currentParams.get('utm_campaign') || null,
            utm_content: currentParams.get('utm_content') || null,
            utm_term: currentParams.get('utm_term') || null,
            gclid: currentParams.get('gclid') || null,
            fbclid: currentParams.get('fbclid') || null,
            check_in: extra.checkIn || null,
            check_out: extra.checkOut || null,
            guests_count: extra.guestsCount || null,
            target_url: extra.targetUrl || null,
        };

        pushDataLayer('click_book_now', payload);

        if (typeof window !== 'undefined') {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            fetch('/api/booking-clicks', {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                },
                body: JSON.stringify(payload),
            }).catch(() => {});
        }
    };

    return {
        getBookingHref,
        getRoomSearchHref,
        getModifyHref,
        submitAlaricPost,
        trackBookNow,
        pushDataLayer,
    };
}

