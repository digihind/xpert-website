/**
 * WordPress-style media library for the admin panel.
 * Expects meta tags: csrf-token, media-library-index, media-library-store
 */
export function registerMediaLibrary(Alpine) {
    if (Alpine.__xpertMediaRegistered) {
        return;
    }
    Alpine.__xpertMediaRegistered = true;

    Alpine.data('xpertMediaLibrary', () => ({
        open: false,
        loading: false,
        error: '',
        q: '',
        folder: '',
        folders: [],
        items: [],
        selected: null,
        onSelect: null,
        uploadFolder: 'media',

        init() {
            window.XpertMedia = {
                open: (opts = {}) => this.show(opts),
            };
        },

        indexUrl() {
            return document.querySelector('meta[name="media-library-index"]')?.content || '/admin/cms/media';
        },

        storeUrl() {
            return document.querySelector('meta[name="media-library-store"]')?.content || '/admin/cms/media';
        },

        csrf() {
            return document.querySelector('meta[name="csrf-token"]')?.content || '';
        },

        async show(opts = {}) {
            this.onSelect = typeof opts.onSelect === 'function' ? opts.onSelect : null;
            this.uploadFolder = opts.folder || 'media';
            this.folder = opts.folder || '';
            this.q = '';
            this.selected = null;
            this.error = '';
            this.open = true;
            await this.fetchItems();
            if (opts.current) {
                this.selected = this.items.find(
                    (i) => i.path === opts.current || i.filename === opts.current || i.path.endsWith('/' + opts.current)
                ) || null;
            }
        },

        close() {
            this.open = false;
            this.onSelect = null;
            this.selected = null;
        },

        choose(item) {
            if (! item) {
                return;
            }
            if (this.onSelect) {
                this.onSelect(item);
            }
            this.close();
        },

        async fetchItems() {
            this.loading = true;
            this.error = '';
            try {
                const params = new URLSearchParams({ json: '1' });
                if (this.q) {
                    params.set('q', this.q);
                }
                if (this.folder) {
                    params.set('folder', this.folder);
                }
                const res = await fetch(`${this.indexUrl()}?${params.toString()}`, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (! res.ok) {
                    throw new Error('Could not load media');
                }
                const data = await res.json();
                this.items = data.items || [];
                this.folders = data.folders || [];
            } catch (e) {
                this.error = e.message || 'Failed to load media';
            } finally {
                this.loading = false;
            }
        },

        async upload(event) {
            const file = event.target.files?.[0];
            event.target.value = '';
            if (! file) {
                return;
            }

            this.error = '';
            this.loading = true;
            try {
                const body = new FormData();
                body.append('file', file);
                body.append('folder', this.uploadFolder || 'media');
                body.append('_token', this.csrf());

                const res = await fetch(this.storeUrl(), {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body,
                });
                const data = await res.json().catch(() => ({}));
                if (! res.ok) {
                    const msg = data.message
                        || Object.values(data.errors || {}).flat()[0]
                        || 'Upload failed';
                    throw new Error(msg);
                }
                await this.fetchItems();
                this.selected = data.item;
            } catch (e) {
                this.error = e.message || 'Upload failed';
            } finally {
                this.loading = false;
            }
        },
    }));
}
