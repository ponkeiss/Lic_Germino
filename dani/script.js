const list = document.querySelectorAll('.list');

function activeLink() {
    if (this.classList.contains('logout')) {
        return;
    }
    list.forEach ((item) => item.classList.remove('active'));
    this.classList.add('active')
}

list.forEach((item) => item.addEventListener('click', activeLink));