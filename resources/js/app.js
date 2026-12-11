const modalIdentitas = document.getElementById('modal-identitas');
const tombolIdentitas = document.getElementById('tombol-identitas');

if (modalIdentitas && tombolIdentitas) {
    let timerTutup;

    const tutupModal = () => {
        modalIdentitas.classList.add('hidden');
        modalIdentitas.classList.remove('flex');
        clearTimeout(timerTutup);
    };

    const bukaModal = () => {
        modalIdentitas.classList.remove('hidden');
        modalIdentitas.classList.add('flex');
        clearTimeout(timerTutup);
        timerTutup = setTimeout(tutupModal, 6000);
    };

    tombolIdentitas.addEventListener('click', () => {
        if (modalIdentitas.classList.contains('hidden')) {
            bukaModal();
        } else {
            tutupModal();
        }
    });

    modalIdentitas.querySelectorAll('[data-tutup-identitas]').forEach((el) => {
        el.addEventListener('click', tutupModal);
    });

    modalIdentitas.addEventListener('click', (event) => {
        if (event.target === modalIdentitas) {
            tutupModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modalIdentitas.classList.contains('hidden')) {
            tutupModal();
        }
    });
}
