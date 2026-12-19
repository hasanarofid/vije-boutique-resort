import { usePage } from '@inertiajs/vue3';
import assets from '../../images-webp.json';

export function useOptimizedImages() {
    const page = usePage();
    const variants = (url) => {
        const localPath = typeof window !== 'undefined' && url?.startsWith(`${window.location.origin}/`)
            ? url.slice(window.location.origin.length)
            : url;
        return Object.entries(assets[localPath] ?? page.props.optimizedUploads?.[localPath] ?? {});
    };

    return {
        imageSource: (url, width = Infinity) => {
            const sizes = variants(url);
            return (sizes.find(([size]) => Number(size) >= width) ?? sizes.at(-1))?.[1] ?? url;
        },
        imageSrcset: (url) => variants(url).map(([width, path]) => `${path} ${width}w`).join(', ') || undefined,
    };
}