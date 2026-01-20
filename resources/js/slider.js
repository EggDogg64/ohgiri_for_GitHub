document.addEventListener('DOMContentLoaded', () => {
    const odai = document.querySelector('#odai-slider');
    if (odai) {
        new Splide('#odai-slider', {
            type: 'loop',
            autoHeight: true,
        }).mount();
    }

    const vote = document.querySelector('#vote-slider');
    if (vote) {
        new Splide('#vote-slider', {
            type: 'loop',
            autoHeight: true,
        }).mount();
    }

    const results = document.querySelector('#results-slider');
    if (results) {
        new Splide('#results-slider', {
            type: 'loop',
            autoHeight: true,
        }).mount();
    }
});