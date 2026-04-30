export const componentDefinitions = [
    { type: 'hero_banner', label: 'Banner Hero' },
    { type: 'text_block', label: 'Blok Teks' },
    { type: 'image_showcase', label: 'Galeri Gambar' },
    { type: 'video_embed', label: 'Embed Video' },
    { type: 'card', label: 'Card' },
    { type: 'dashboard_chart', label: 'Grafik Dashboard' },
]

export function createDefaultStyleConfig() {
    return {
        color_mode: 'transparent',
        theme_color: 'primary',
        custom_color: '#ffffff',
        background_image: '',
        gradient_type: 'none',
        gradient_angle: 135,
        gradient_stops: [
            { color: '#2563eb', position: 0 },
            { color: '#0f766e', position: 100 },
        ],
        padding: { top: 0, right: 0, bottom: 0, left: 0 },
        margin: { top: 0, right: 0, bottom: 0, left: 0 },
        border_width: 0,
        border_color: '#d7e3f0',
        border_radius: 0,
        width_value: 100,
        width_unit: '%',
        height: 0,
        opacity: 1,
        shadow: 0,
    }
}

export function createDefaultComponentData(type) {
    switch (type) {
        case 'hero_banner':
            return {
                title: 'Hero title',
                subtitle: 'Tambahkan subjudul hero di sini.',
                background_mode: 'color',
                background_image: '',
                background_color: '#2563eb',
                background_gradient_from: '#2563eb',
                background_gradient_to: '#0f766e',
                overlay_opacity: 0.15,
                cta_text: 'Pelajari lebih lanjut',
                cta_url: '#',
                alignment: 'left',
            }
        case 'text_block':
            return {
                heading_text: 'Judul teks',
                heading_level: 'h2',
                body: 'Konten teks.',
                align: 'left',
            }
        case 'image_showcase':
            return {
                title: 'Showcase',
                display_mode: 'single',
                images: [
                    { url: 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=80', caption: 'Gambar utama' },
                ],
            }
        case 'video_embed':
            return {
                title: 'Video',
                source_type: 'youtube',
                video_url: 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                aspect_ratio: '16:9',
                description: 'Deskripsi video.',
            }
        case 'card':
            return {
                image: '',
                title: 'Card title',
                description: 'Deskripsi singkat card.',
                button_text: 'Lihat detail',
                button_url: '#',
                hover_effect: 'lift',
            }
        case 'dashboard_chart':
            return {
                title: 'Chart',
                summary: 'Ringkasan chart.',
                chart_type: 'bar',
                source_type: 'internal',
                internal_page_slug: '',
                api_url: '',
                json_root: '',
                x_field: '',
                y_field: '',
                accent_color: '#2563eb',
            }
        default:
            return {}
    }
}

export function createComponent(type = 'text_block') {
    return {
        type,
        spans: {
            desktop: 12,
            tablet: 12,
            mobile: 12,
        },
        data: createDefaultComponentData(type),
        styles: createDefaultStyleConfig(),
    }
}

export function createSection(index = 0) {
    return {
        name: `Section ${index + 1}`,
        row_mode: 'auto',
        styles: createDefaultStyleConfig(),
        components: [createComponent('text_block')],
    }
}

export function createDataField(index = 0) {
    return {
        name: `field_${index + 1}`,
        label: `Kolom ${index + 1}`,
        type: 'text',
    }
}

export function createDataEntry(schema = []) {
    return Object.fromEntries(
        schema.map((field) => [field.name, field.type === 'boolean' ? false : ''])
    )
}

export function createDataQuery() {
    return {
        filters: [],
        sort_field: null,
        sort_direction: 'asc',
        limit: null,
    }
}
