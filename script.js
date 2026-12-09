
const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");

if (menuToggle && navMenu) {
    menuToggle.addEventListener("click", () => {
        navMenu.classList.toggle("show");
    });
}


const chapters = {
    chapter1: {
        title: "The Search for Family",
        description: "Victor travels overseas in search of his missing mother. This journey becomes the beginning of an extraordinary adventure."
    },
    chapter2: {
        title: "The Power of Mjolnir",
        description: "Victor discovers the mysterious power of Thor's legendary hammer and learns that his destiny is connected to the world of Norse mythology."
    },
    chapter3: {
        title: "The Rise of Hammerman",
        description: "Victor accepts his responsibility as a hero and faces dangerous enemies to protect the people he loves."
    }
};

document.querySelectorAll(".chapter-btn").forEach(button => {
    button.addEventListener("click", () => {
        document.querySelectorAll(".chapter-btn").forEach(btn => {
            btn.classList.remove("active");
        });

        button.classList.add("active");

        const chapter = chapters[button.dataset.chapter];

        document.querySelector("#chapterDisplay").innerHTML = `
            <h3>${chapter.title}</h3>
            <p>${chapter.description}</p>
        `;
    });
});


const searchInput = document.getElementById("characterSearch");

if (searchInput) {
    searchInput.addEventListener("input", () => {
        const keyword = searchInput.value.toLowerCase();

        document.querySelectorAll(".character-card").forEach(card => {
            card.style.display = card.dataset.name.includes(keyword)
                ? "block"
                : "none";
        });
    });
}



const characterModal = document.getElementById("characterModal");

document.querySelectorAll(".details-btn").forEach(button => {
    button.addEventListener("click", () => {
        document.getElementById("modalTitle").textContent =
            button.dataset.title;

        document.getElementById("modalDescription").textContent =
            button.dataset.description;

        characterModal.style.display = "flex";
    });
});

const modalClose = document.getElementById("modalClose");

if (modalClose) {
    modalClose.addEventListener("click", () => {
        characterModal.style.display = "none";
    });
}



document.querySelectorAll(".filter-btn").forEach(button => {
    button.addEventListener("click", () => {
        document.querySelectorAll(".filter-btn").forEach(btn => {
            btn.classList.remove("active");
        });

        button.classList.add("active");

        const filter = button.dataset.filter;

        document.querySelectorAll(".gallery-item").forEach(item => {
            item.style.display =
                filter === "all" || item.dataset.category === filter
                    ? "block"
                    : "none";
        });
    });
});


const lightbox = document.getElementById("lightbox");

document.querySelectorAll(".gallery-item img").forEach(image => {
    image.addEventListener("click", () => {
        document.getElementById("lightboxImage").src = image.src;
        lightbox.style.display = "flex";
    });
});

const lightboxClose = document.getElementById("lightboxClose");

if (lightboxClose) {
    lightboxClose.addEventListener("click", () => {
        lightbox.style.display = "none";
    });
}

if (lightbox) {
    lightbox.addEventListener("click", event => {
        if (event.target === lightbox) {
            lightbox.style.display = "none";
        }
    });
}


const contactForm = document.getElementById("contactForm");

if (contactForm) {
    contactForm.addEventListener("submit", event => {
        event.preventDefault();

        const name = document.getElementById("name").value.trim();
        const email = document.getElementById("email").value.trim();
        const message = document.getElementById("message").value.trim();

        if (!name || !email || !message) {
            document.getElementById("formMessage").textContent =
                "Please complete all required fields.";
            return;
        }

        document.getElementById("formMessage").textContent =
            `Thank you, ${name}! Your message has been validated. This demo does not send or store messages.`;

        contactForm.reset();
    });
}


document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        if (characterModal) characterModal.style.display = "none";
        if (lightbox) lightbox.style.display = "none";
    }
});