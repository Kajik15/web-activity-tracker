document.addEventListener("DOMContentLoaded", function () {
    const file = document.getElementById('new_profile_pic');
    const box = document.getElementsByClassName('profile_pic_preview')[0];
    const fields = file.form.elements;
    const img = new Image();
    let x = 50, y = 50;

    function move(dx, dy) {
        if (!img.width) return;
        const scale = box.clientWidth / Math.min(img.width, img.height) * fields.zoom.value;
        const w = img.width * scale, h = img.height * scale;
        const clamp = v => Math.max(0, Math.min(100, v));
        x = clamp(x - dx * 100 / (w - box.clientWidth || 1));
        y = clamp(y - dy * 100 / (h - box.clientWidth || 1));
        box.style.backgroundSize = `${w}px ${h}px`;
        box.style.backgroundPosition = `${x}% ${y}%`;
        fields.x.value = x;
        fields.y.value = y;
    }
    img.onload = () => {
        box.style.backgroundImage = `url(${img.src})`;
        x = y = 50;
        fields.zoom.value = 1;
        file.form.classList.add('has_image');
        move(0, 0);
    };
    file.onchange = () => file.files[0] && (img.src = URL.createObjectURL(file.files[0]));
    fields.zoom.oninput = () => move(0, 0);
    box.onpointerdown = e => box.setPointerCapture(e.pointerId);
    box.onpointermove = e => e.buttons && move(e.movementX, e.movementY);
    file.form.onsubmit = e => { e.preventDefault(); getData(e.target); };
});