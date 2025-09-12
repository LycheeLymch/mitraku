// JavaScript untuk interaktivitas form pelamar
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('applicantForm');
    const resumeInput = document.getElementById('resume');

    // Membuat elemen label untuk menampilkan nama file yang diupload
    const resumeLabel = document.createElement('small');
    resumeLabel.id = 'resumeLabel';
    resumeInput.parentNode.appendChild(resumeLabel);

    // Update nama file saat file dipilih
    resumeInput.addEventListener('change', function () {
        if (this.files.length > 0) {
            resumeLabel.textContent = `File terpilih: ${this.files[0].name}`;
        } else {
            resumeLabel.textContent = '';
        }
    });

    // Validasi form sederhana saat submit
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const name = form.name.value.trim();
        const email = form.email.value.trim();
        const position = form.position.value;

        if (!name) {
            alert('Nama lengkap harus diisi.');
            form.name.focus();
            return;
        }

        if (!email) {
            alert('Email harus diisi.');
            form.email.focus();
            return;
        }

        if (!position) {
            alert('Posisi yang dilamar harus dipilih.');
            form.position.focus();
            return;
        }

        alert('Data pelamar berhasil disimpan!');

        form.reset();
        resumeLabel.textContent = '';
    });
});
