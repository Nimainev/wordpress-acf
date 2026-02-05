const modal = document.getElementById("modal");
const modalClose = document.getElementById("modalClose");

const certType = document.getElementById("certType");
const certPrice = document.getElementById("certPrice");

const modalForm = document.getElementById("modalForm");


// ✅ 1. Радиокнопки (только если есть карточки товаров)
document.querySelectorAll(".gift__card").forEach((card, index) => {
    const radios = card.querySelectorAll("input[type='radio']");
    radios.forEach((radio, i) => {
        radio.name = `kids-${index + 1}`;
        radio.checked = i === 0;
    });
});


// ✅ 2. Универсальное открытие модалки по любой кнопке (исправлено на closest)
document.addEventListener("click", (e) => {

    const trigger = e.target.closest(".open-modal");
    if (!trigger) return;

    // защита, если модалки нет
    if (!modal) return;

    // Если кнопка внутри карточки товара
    const card = trigger.closest(".gift__card");

    if (card) {
        // берём выбранную радиокнопку
        const selected = card.querySelector("input[type='radio']:checked");

        if (certType) certType.value = trigger.dataset.type || "Товар";
        if (certPrice) certPrice.value = selected ? selected.value : "";
    }
    else {
        // Если это обычная кнопка НЕ товар
        if (certType) certType.value = trigger.dataset.type || "Заявка";
        if (certPrice) certPrice.value = "";
    }

    modal.classList.add("active");
});


// ✅ 3. Закрытие модалки (защита от null)
if (modalClose && modal) {
    modalClose.addEventListener("click", () => {
        modal.classList.remove("active");
    });
}

if (modal) {
    modal.addEventListener("click", (e) => {
        if (e.target === modal) modal.classList.remove("active");
    });
}


// ✅ 4. Отправка формы (твоя логика сохранена) + защита от null
if (modalForm && modal) {
    modalForm.addEventListener("submit", (e) => {
        e.preventDefault();

        const data = new FormData(modalForm);

        console.log("Отправка:");
        for (let pair of data.entries()) {
            console.log(pair[0], pair[1]);
        }

        alert("Заявка отправлена ✅");

        modal.classList.remove("active");
        modalForm.reset();
    });
}



// ==========================
// FAQ
// ==========================
document.querySelectorAll('.faq__question').forEach(button => {
    button.addEventListener('click', () => {
        const currentItem = button.closest('.faq__item');
        if (!currentItem) return;

        document.querySelectorAll('.faq__item').forEach(item => {
            if (item !== currentItem) {
                item.classList.remove('is-active');
            }
        });

        currentItem.classList.toggle('is-active');
    });
});



// ==========================
// Tabs
// ==========================
const buttons = document.querySelectorAll('.tab-btn');
const groups = document.querySelectorAll('.cards-group');

if (buttons.length && groups.length) {
    buttons.forEach((btn, index) => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            groups.forEach((group, i) => {
                if (i === index) {
                    group.classList.remove('hidden');
                } else {
                    group.classList.add('hidden');
                }
            });
        });
    });
}



// ==========================
// Swiper (после загрузки DOM, иначе слайдер не найдётся)
// ==========================
function initSwipers() {
    if (typeof Swiper === "undefined") return;

    if (document.querySelector(".myCourts")) {
        new Swiper(".myCourts", {
            pagination: {
                el: ".myCourts .swiper-pagination",
                clickable: true,
            },
            loop: true,
        });
    }

    if (document.querySelector(".mySertifi")) {
        new Swiper(".mySertifi", {
            slidesPerView: 4,
            spaceBetween: 30,
            breakpoints: {
                0: { slidesPerView: 1 },
                500: { slidesPerView: 2, spaceBetween: 15 },
                768: { slidesPerView: 4 },
            },
            pagination: {
                el: ".mySertifi .swiper-pagination",
                clickable: true,
            },
        });
    }
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initSwipers);
} else {
    initSwipers();
}



// ==========================
// Burger
// ==========================
const burger = document.querySelector('.burger');
const menu = document.querySelector('.header__menu');
const overlay = document.querySelector('.menu-overlay');
const menuLinks = document.querySelectorAll('.header__menu-link');
const menuButton = document.querySelector('.header__buttons-btns');

function closeMenu() {
    if (burger) burger.classList.remove('active');
    if (menu) menu.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
}

if (burger && menu && overlay) {
    burger.addEventListener('click', () => {
        burger.classList.toggle('active');
        menu.classList.toggle('active');
        overlay.classList.toggle('active');
    });

    overlay.addEventListener('click', closeMenu);

    // ✅ закрытие меню по ссылке, но НЕ закрываем если это open-modal
    menuLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            if (e.target.closest(".open-modal")) return;
            closeMenu();
        });
    });
}

if (menuButton) {
    menuButton.addEventListener('click', closeMenu);
}

document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modal && modal.classList.contains("active")) {
        modal.classList.remove("active");
    }
});
