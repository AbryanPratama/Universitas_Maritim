/* Modul Pelatihan Bahari — pencarian, filter, dan detail jadwal (Alpine.js) */
export default function scheduleApp(courses = [], initial = {}) {
    return {
        courses,
        q: initial.q || '',
        kategori: initial.kategori || 'Semua',
        status: initial.status || 'Semua',
        selected: null,
        kategoriOptions: ['Pelatihan Keselamatan', 'Praktik Pelayaran', 'Sertifikasi'],
        statusOptions: ['Semua', 'Terjadwal', 'Berlangsung', 'Selesai'],

        init() {
            if (initial.kode) {
                const target = this.courses.find((item) => item.kode_jadwal === initial.kode);
                if (target) {
                    this.openDetail(target);
                }
            }
        },

        get filtered() {
            const keyword = (this.q || '').trim().toLowerCase();

            return this.courses.filter((item) => {
                const haystack = [
                    item.judul,
                    item.kapal_latih,
                    item.kategori,
                    item.instruktur,
                    item.kode_jadwal,
                    item.lokasi,
                    item.deskripsi,
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();

                const cocokPencarian = !keyword || haystack.includes(keyword);
                const cocokKategori = this.kategori === 'Semua' || item.kategori === this.kategori;
                const cocokStatus = this.status === 'Semua' || item.status === this.status;

                return cocokPencarian && cocokKategori && cocokStatus;
            });
        },

        resetFilters() {
            this.q = '';
            this.kategori = 'Semua';
            this.status = 'Semua';
        },

        setStatus(status) {
            this.status = status;
        },

        statusBadgeClass(status) {
            if (status === 'Berlangsung') {
                return 'bg-success-tint text-success';
            }
            if (status === 'Terjadwal') {
                return 'bg-light-secondary-container text-light-on-secondary-container';
            }
            return 'bg-light-surface-container-high text-light-on-surface-variant';
        },

        quotaBadgeClass(course) {
            if (course.sisa_kursi <= 0) {
                return course.status === 'Selesai'
                    ? 'bg-light-surface-container-high text-light-on-surface-variant'
                    : 'bg-error text-pure-white';
            }
            if (course.sisa_kursi <= 5) {
                return 'bg-gold-tint text-light-tertiary';
            }
            return 'bg-light-secondary-container text-light-on-secondary-container';
        },

        progressBarClass(course) {
            if (course.sisa_kursi <= 0) {
                return course.status === 'Selesai' ? 'bg-light-on-surface-variant' : 'bg-error';
            }
            if (course.sisa_kursi <= 5) {
                return 'bg-warm-gold';
            }
            return 'bg-light-secondary';
        },

        sisaLabel(course) {
            return course.sisa_kursi > 0 ? `Sisa ${course.sisa_kursi} Kursi` : 'Kuota Penuh';
        },

        openDetail(course) {
            this.selected = course;
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => {
                const closeButton = document.getElementById('close-detail-modal');
                if (closeButton) {
                    closeButton.focus();
                }
            });
        },

        closeDetail() {
            this.selected = null;
            document.body.classList.remove('overflow-hidden');
        },
    };
}
