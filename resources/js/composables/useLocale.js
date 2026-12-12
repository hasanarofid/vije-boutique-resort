import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

export function useLocale() {
    const page = usePage();

    const currentLocale = computed(() => page.props?.locale || 'en');

    const languages = computed(() => {
        const list = page.props?.languages || [];
        if (list.length > 0) return list;
        return [
            { code: 'en', name: 'English', native_name: 'English', is_default: true },
            { code: 'fr', name: 'French', native_name: 'Français', is_default: false },
            { code: 'zh', name: 'Chinese', native_name: '中文', is_default: false },
        ];
    });

    const t = (key) => {
        const dict = page.props?.translations || {};
        return dict[key] || key;
    };

    const switchLanguage = (code) => {
        const rawPath = window.location.pathname || '/';
        const knownCodes = languages.value.map((l) => l.code);
        const segments = rawPath.split('/').filter(Boolean);
        if (segments.length > 0 && (knownCodes.includes(segments[0]) || /^[a-z]{2}$/.test(segments[0]))) {
            segments.shift();
        }
        const rest = segments.length > 0 ? '/' + segments.join('/') : '';
        const target = `/${code}${rest}`;
        window.location.href = `/lang/${code}?redirect=${encodeURIComponent(target)}`;
    };

    return {
        currentLocale,
        languages,
        t,
        switchLanguage,
    };
}
