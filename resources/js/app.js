import Alpine from 'alpinejs';

const MAKS_SISI = 1200;

/** Shrinks the photo in the browser so uploads stay fast on weak hospital signal. */
async function kompres(file) {
    const gambar = await createImageBitmap(file, { imageOrientation: 'from-image' });
    const skala = Math.min(1, MAKS_SISI / Math.max(gambar.width, gambar.height));
    const kanvas = document.createElement('canvas');
    kanvas.width = Math.round(gambar.width * skala);
    kanvas.height = Math.round(gambar.height * skala);

    const konteks = kanvas.getContext('2d');
    konteks.fillStyle = '#fff';
    konteks.fillRect(0, 0, kanvas.width, kanvas.height);
    konteks.drawImage(gambar, 0, 0, kanvas.width, kanvas.height);

    const blob = await new Promise((selesai) => kanvas.toBlob(selesai, 'image/jpeg', 0.8));
    if (!blob) throw new Error('kompresi gagal');

    return new File([blob], 'foto.jpg', { type: 'image/jpeg' });
}

Alpine.data('formBarang', (fotoAwal) => ({
    pratinjau: fotoAwal,
    memproses: false,
    mengirim: false,
    galat: '',
    ukuran: '',

    async pilih(event) {
        const asli = event.target.files[0];
        event.target.value = '';
        if (!asli) return;

        this.memproses = true;
        this.galat = '';
        let hasil = asli;
        try {
            hasil = await kompres(asli);
        } catch {
            // The browser cannot decode it: send the original and let the server validate.
        }

        const wadah = new DataTransfer();
        wadah.items.add(hasil);
        this.$refs.foto.files = wadah.files;

        if (this.pratinjau?.startsWith('blob:')) URL.revokeObjectURL(this.pratinjau);
        this.pratinjau = URL.createObjectURL(hasil);
        this.ukuran = `${Math.max(1, Math.round(hasil.size / 1024))} KB`;
        this.memproses = false;
    },

    kirim(event) {
        if (this.mengirim || this.memproses) return event.preventDefault();

        if (!this.pratinjau) {
            this.galat = 'Foto barangnya belum ada. Ambil foto dulu ya.';
        } else if (!navigator.onLine) {
            this.galat = 'Sinyal terputus. Foto dan isian masih ada di sini, simpan lagi saat sinyal kembali.';
        } else {
            this.mengirim = true;
            return;
        }

        event.preventDefault();
        this.$refs.areaFoto.scrollIntoView({ block: 'center' });
    },
}));

Alpine.data('pencarian', () => ({
    memuat: false,
    gagal: false,
    permintaan: null,

    async cari() {
        const form = this.$refs.form;
        const isi = [...new FormData(form)].filter(([, nilai]) => nilai !== '');
        const url = new URL(form.action);
        url.search = new URLSearchParams(isi);

        this.permintaan?.abort();
        this.permintaan = new AbortController();
        this.memuat = true;
        this.gagal = false;

        try {
            const balasan = await fetch(url, { signal: this.permintaan.signal, headers: { Accept: 'text/html' } });
            // A redirect here means the session ended.
            if (balasan.redirected) return window.location.reload();
            if (!balasan.ok) throw new Error(balasan.status);

            const halaman = new DOMParser().parseFromString(await balasan.text(), 'text/html');
            document.querySelectorAll('[data-segar]').forEach((el) => el.replaceWith(halaman.getElementById(el.id)));
            history.replaceState(null, '', url);
            this.memuat = false;
        } catch (galat) {
            if (galat.name === 'AbortError') return;
            this.memuat = false;
            this.gagal = true;
        }
    },
}));

// Coming back with the browser button must not leave the save button stuck on "Menyimpan".
window.addEventListener('pageshow', (event) => {
    if (event.persisted) window.location.reload();
});

window.Alpine = Alpine;
Alpine.start();
