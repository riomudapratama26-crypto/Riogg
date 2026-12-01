import { local as storageLocal } from '@/routes/storage';

export type UserRole = 'admin' | 'editor' | 'siswa';

export interface AuthUser {
    id: number;
    name: string;
    email: string;
    role: UserRole;
    avatar?: string | null;
    email_verified_at?: string | null;
    created_at?: string;
    updated_at?: string;
}

export interface SchoolProfile {
    id?: number;
    school_name: string;
    tagline?: string | null;
    about?: string | null;
    address?: string | null;
    phone?: string | null;
    email?: string | null;
    website?: string | null;
    logo_path?: string | null;
    hero_image_path?: string | null;
    whatsapp_number?: string | null;
    facebook_url?: string | null;
    instagram_url?: string | null;
    youtube_url?: string | null;
    founded_year?: number | null;
    created_at?: string;
    updated_at?: string;
}

export interface Category {
    id: number;
    name: string;
    slug: string;
    description?: string | null;
    is_active: boolean;
    created_at?: string;
    updated_at?: string;
}

export interface Album {
    id: number;
    category_id: number;
    title: string;
    slug: string;
    description?: string | null;
    event_date?: string | null;
    cover_photo_path?: string | null;
    is_featured: boolean;
    is_published: boolean;
    category?: Category;
    photos_count?: number;
    created_at?: string;
    updated_at?: string;
}

export interface Photo {
    id: number;
    album_id: number;
    title?: string | null;
    caption?: string | null;
    file_path: string;
    thumbnail_path?: string | null;
    taken_at?: string | null;
    sort_order: number;
    is_featured: boolean;
    views_count: number;
    album?: Album;
    created_at?: string;
    updated_at?: string;
}

export interface Video {
    id: number;
    title: string;
    slug: string;
    description?: string | null;
    source_type: string;
    video_url?: string | null;
    file_path?: string | null;
    thumbnail_path?: string | null;
    event_date?: string | null;
    is_published: boolean;
    created_at?: string;
    updated_at?: string;
}

export interface Post {
    id: number;
    title: string;
    slug: string;
    excerpt?: string | null;
    body: string;
    cover_image_path?: string | null;
    published_at?: string | null;
    is_published: boolean;
    author_id?: number | null;
    created_at?: string;
    updated_at?: string;
}

export interface Paginated<T> {
    data: T[];
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
    current_page: number;
    last_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

export interface Filters {
    search?: string;
    category?: string | number;
    album?: string | number;
    year?: string | number | null;
    role?: string;
    [key: string]: string | number | boolean | null | undefined;
}

/**
 * Files are stored on the `public` disk, so public URLs are served from /storage.
 * Absolute and data URLs are passed through so remote thumbnails keep working.
 */
export function assetUrl(path?: string | null): string {
    if (!path) {
        return '';
    }

    if (/^(https?:|data:|blob:|\/)/i.test(path)) {
        return path;
    }

    return storageLocal.url(path.replace(/^\/+/, '').replace(/^storage\//, ''));
}
