// nav active states (keeps your original behavior)
document.querySelectorAll(".nav-link").forEach(function (link) {
    link.addEventListener("click", function (e) {
        // Prevent default for dropdown links to avoid navigation
        if (this.closest(".dropdown")) {
            e.preventDefault();
        }

        // Remove 'active' from all nav links
        document.querySelectorAll(".nav-link").forEach(function (nav) {
            nav.classList.remove("active");
        });
        // Add 'active' to the clicked link
        this.classList.add("active");
    });
});

// safe guards when id elements exist
const announcementDropdown = document.getElementById("announcementDropdown");
if (announcementDropdown) {
    announcementDropdown.addEventListener("click", function (e) {
        if (!this.parentElement.classList.contains("show")) {
            window.location = this.getAttribute("href");
        }
    });
}
const contactsDropdown = document.getElementById("contactsDropdown");
if (contactsDropdown) {
    contactsDropdown.addEventListener("click", function (e) {
        if (!this.parentElement.classList.contains("show")) {
            window.location = this.getAttribute("href");
        }
    });
}
const ratesDropdown = document.getElementById("ratesDropdown");
if (ratesDropdown) {
    ratesDropdown.addEventListener("click", function (e) {
        if (!this.parentElement.classList.contains("show")) {
            window.location = this.getAttribute("href");
        }
    });
}

/* ---------------------------
  Your old card carousel (guarded)
  if the page doesn't contain the old carousel, this simply returns
---------------------------- */
(() => {
    const container = document.querySelector(".carousel-container");
    const track = document.querySelector(".carousel-track");
    if (!container || !track) return; // safe exit when carousel not on page

    const cards = Array.from(track.children);
    const prevBtn = document.querySelector(".carousel-btn.prev");
    const nextBtn = document.querySelector(".carousel-btn.next");

    let visible = 3; // number of visible cards
    let index = 0; // current left-most visible card index
    let cardWidth = 0;
    let gap = 0;
    let step = 0;
    let maxIndex = 0;

    function measure() {
        if (!cards.length) return;
        cardWidth = cards[0].getBoundingClientRect().width;
        if (cards.length > 1) {
            const r1 = cards[0].getBoundingClientRect().right;
            const l2 = cards[1].getBoundingClientRect().left;
            gap = Math.round((l2 - r1) * 100) / 100;
        } else {
            const cs = getComputedStyle(track);
            gap = parseFloat(cs.gap) || 0;
        }
        step = cardWidth + gap;
        const cssVisible =
            parseInt(
                getComputedStyle(document.documentElement).getPropertyValue(
                    "--visible",
                ),
            ) || visible;
        visible = cssVisible;
        maxIndex = Math.max(0, cards.length - visible);
    }

    function update() {
        index = Math.max(0, Math.min(index, maxIndex));
        const moveX = Math.round(index * step * 100) / 100;
        track.style.transform = `translateX(-${moveX}px)`;
        if (prevBtn) prevBtn.disabled = index <= 0;
        if (nextBtn) nextBtn.disabled = index >= maxIndex;
    }

    if (prevBtn) {
        prevBtn.addEventListener("click", () => {
            if (index > 0) {
                index--;
                update();
            }
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener("click", () => {
            if (index < maxIndex) {
                index++;
                update();
            }
        });
    }

    window.addEventListener("load", () => {
        measure();
        update();
    });
    window.addEventListener("resize", () => {
        measure();
        update();
    });

    measure();
    update();
})();

/* ---------------------------
  Gallery (main image + thumbnails) - matches your HTML classes exactly
---------------------------- */
document.addEventListener("DOMContentLoaded", () => {
    const mainImg = document.querySelector(".cg-main");
    const thumbs = Array.from(document.querySelectorAll(".cg-thumbs img"));
    const prevBtn = document.querySelector(".cg-side.prev");
    const nextBtn = document.querySelector(".cg-side.next");
    const thumbRow = document.querySelector(".cg-thumbs");
    const thumbPrev = document.querySelector(".thumb-nav.left");
    const thumbNext = document.querySelector(".thumb-nav.right");

    if (!mainImg || thumbs.length === 0) return; // no gallery on page

    // If the CSS currently uses grid, switch the thumbnail container to a horizontal, scrollable row
    // This is done at runtime so you don't need to change many lines of CSS right away.
    if (thumbRow) {
        const cs = getComputedStyle(thumbRow);
        if (cs.display === "grid") {
            thumbRow.style.display = "flex";
            thumbRow.style.overflowX = "auto";
            thumbRow.style.scrollBehavior = "smooth";
            thumbRow.style.gap = cs.gap || "8px";
        }
    }

    let currentIndex = 0;

    function showImage(index) {
        if (index < 0) index = thumbs.length - 1;
        if (index >= thumbs.length) index = 0;
        currentIndex = index;
        mainImg.src = thumbs[currentIndex].src;

        thumbs.forEach((t) => t.classList.remove("active-thumb"));
        thumbs[currentIndex].classList.add("active-thumb");

        // ensure active thumbnail is visible in the thumbnail scroller
        try {
            thumbs[currentIndex].scrollIntoView({
                behavior: "smooth",
                inline: "center",
                block: "nearest",
            });
        } catch (err) {
            // fallback if not supported
            thumbs[currentIndex].scrollIntoView();
        }
    }

    // prev/next on main image
    if (prevBtn)
        prevBtn.addEventListener("click", () => showImage(currentIndex - 1));
    if (nextBtn)
        nextBtn.addEventListener("click", () => showImage(currentIndex + 1));

    // clicking thumbnails
    thumbs.forEach((thumb, i) => {
        thumb.addEventListener("click", () => showImage(i));
        // improve accessibility: keyboard focus
        thumb.tabIndex = 0;
        thumb.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                showImage(i);
            }
        });
    });

    // thumb-nav left/right scrolling
    if (thumbPrev && thumbRow) {
        thumbPrev.addEventListener("click", () => {
            // scroll by two thumbnails width (or container width fallback)
            const first = thumbs[0];
            const gap = parseFloat(getComputedStyle(thumbRow).gap) || 8;
            const w = first.getBoundingClientRect().width + gap;
            thumbRow.scrollBy({ left: -w * 2, behavior: "smooth" });
        });
    }
    if (thumbNext && thumbRow) {
        thumbNext.addEventListener("click", () => {
            const first = thumbs[0];
            const gap = parseFloat(getComputedStyle(thumbRow).gap) || 8;
            const w = first.getBoundingClientRect().width + gap;
            thumbRow.scrollBy({ left: w * 2, behavior: "smooth" });
        });
    }

    // optional keyboard support for main image
    document.addEventListener("keydown", (e) => {
        if (e.key === "ArrowLeft") showImage(currentIndex - 1);
        if (e.key === "ArrowRight") showImage(currentIndex + 1);
    });

    // initialize
    showImage(0);
});
const cards = document.querySelectorAll("#newsGrid .news-card");
const itemsPerPage = 6; // 3 per row × 2 rows
let currentPage = 1;
let totalPages = Math.ceil(cards.length / itemsPerPage);
const pagination = document.getElementById("pagination");

function changePage(page, scroll = true) {
    if (page < 1 || page > totalPages) return;
    currentPage = page;

    let start = (page - 1) * itemsPerPage;
    let end = start + itemsPerPage;

    cards.forEach((card, i) => {
        card.style.display = i >= start && i < end ? "block" : "none";
    });

    document
        .querySelectorAll(".pagination .page-btn")
        .forEach((btn) => btn.classList.remove("active"));

    let pageBtns = document.querySelectorAll(".pagination .page-btn");
    if (pageBtns[page]) pageBtns[page].classList.add("active");

    // ✅ Always go to the very top of the page
    if (scroll) {
        window.scrollTo({ top: 0, behavior: "smooth" });
    }
}

function prevPage() {
    changePage(currentPage - 1);
}
function nextPage() {
    changePage(currentPage + 1);
}

// init without scrolling
changePage(1, false);

/* Append/replace this block in script.js (keeps everything guarded and safe) */
document.addEventListener("DOMContentLoaded", () => {
    const photos = Array.from(document.querySelectorAll(".photo img"));
    const lightbox = document.getElementById("lightbox");
    if (!photos.length || !lightbox) return;

    const lbInner = lightbox.querySelector(".lightbox-inner");
    const lbImg = lightbox.querySelector("#lightbox-img");
    const lbClose = lightbox.querySelector(".lightbox-close");
    const lbPrev = lightbox.querySelector(".lightbox-prev");
    const lbNext = lightbox.querySelector(".lightbox-next");

    let currentIndex = 0;

    function showImage(index) {
        if (index < 0) index = photos.length - 1;
        if (index >= photos.length) index = 0;
        currentIndex = index;
        lbImg.src = photos[currentIndex].src;
        lbImg.alt = photos[currentIndex].alt || "";
    }

    function openLightbox(index) {
        showImage(index);
        lightbox.classList.add("open");
        lightbox.setAttribute("aria-hidden", "false");
        document.documentElement.style.overflow = "hidden";
        setTimeout(() => lbClose.focus(), 100);
    }

    function closeLightbox() {
        lightbox.classList.remove("open");
        lightbox.setAttribute("aria-hidden", "true");
        document.documentElement.style.overflow = "";
        setTimeout(() => {
            lbImg.src = "";
        }, 300);
    }

    // Attach click events to thumbnails
    photos.forEach((img, index) => {
        img.style.cursor = "zoom-in";
        img.addEventListener("click", () => openLightbox(index));
        img.tabIndex = 0;
        img.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                openLightbox(index);
            }
        });
    });

    // Controls
    lbClose.addEventListener("click", closeLightbox);
    lbPrev.addEventListener("click", () => showImage(currentIndex - 1));
    lbNext.addEventListener("click", () => showImage(currentIndex + 1));

    // Keyboard navigation
    document.addEventListener("keydown", (e) => {
        if (!lightbox.classList.contains("open")) return;
        if (e.key === "Escape") closeLightbox();
        if (e.key === "ArrowLeft") showImage(currentIndex - 1);
        if (e.key === "ArrowRight") showImage(currentIndex + 1);
    });

    // Clicking outside inner closes
    lightbox.addEventListener("click", (e) => {
        if (e.target === lightbox) closeLightbox();
    });
    lbInner.addEventListener("click", (e) => e.stopPropagation());
});

document.querySelectorAll(".sortable-table").forEach((table) => {
    table.querySelectorAll("th").forEach((header, colIndex) => {
        header.addEventListener("click", () => {
            const rows = Array.from(table.querySelectorAll("tbody tr"));
            const asc = header.classList.toggle("asc");

            rows.sort((a, b) => {
                let valA = a.children[colIndex].innerText.trim();
                let valB = b.children[colIndex].innerText.trim();

                if (!isNaN(valA) && !isNaN(valB)) {
                    valA = Number(valA);
                    valB = Number(valB);
                } else if (
                    !isNaN(Date.parse(valA)) &&
                    !isNaN(Date.parse(valB))
                ) {
                    valA = new Date(valA);
                    valB = new Date(valB);
                }

                return asc ? (valA > valB ? 1 : -1) : valA < valB ? 1 : -1;
            });

            table.querySelector("tbody").append(...rows);

            // Update icons
            table
                .querySelectorAll("th i")
                .forEach(
                    (icon) =>
                        (icon.className = "bi bi-arrow-down-up sort-icon"),
                );
            header.querySelector("i").className = asc
                ? "bi bi-caret-up-fill text-primary"
                : "bi bi-caret-down-fill text-primary";
        });
    });
});

// Banner-aware Header
const header = document.querySelector(".M1_navbar");
const mainContent = document.querySelector("main.m_body");

if (header && mainContent) {
    const isHomePage = document.body.classList.contains("home-page");
    const isAboutPage = document.body.classList.contains("about-page");
    const isCoursesPage = document.body.classList.contains("courses-page");
    const isMembershipPage =
        document.body.classList.contains("membership-page");
    const isAnnouncementPage =
        document.body.classList.contains("announcement-page") ||
        document.body.classList.contains("announcement-detail-page");
    const hasGallerySelection = new URLSearchParams(window.location.search).has(
        "gallery",
    );

    const isTournamentGalleryPage =
        document.body.classList.contains("tournament-gallery-page") ||
        document.body.classList.contains("tournament-gallery-detail-page") ||
        hasGallerySelection;
    const isAnnouncementDetailPage = document.body.classList.contains(
        "announcement-detail-page",
    );
    const isClubhousePage = document.body.classList.contains("clubhouse-page");
    const isGrillPage = document.body.classList.contains("grill-page");
    const isTeehousePage = document.body.classList.contains("teehouse-page");
    const isLangerPage = document.body.classList.contains("langer-page");
    const isCouplesPage = document.body.classList.contains("couples-page");
    const isCourseSchedulePage = document.body.classList.contains(
        "course-schedule-page",
    );
    const isTournamentRatesPage = document.body.classList.contains(
        "tournament-rates-page",
    );
    const isHoleInOnePage =
        document.body.classList.contains("hole-in-one-page");
    const isRatesPage = document.body.classList.contains("rates-page");
    const isContactUsPage = document.body.classList.contains("contact-us-page");
    const isCareersPage = document.body.classList.contains("careers-page");
    const isMembershipApplicationPage = document.body.classList.contains(
        "membership-application-page",
    );

    if (
        isHomePage ||
        isAboutPage ||
        isCoursesPage ||
        isMembershipPage ||
        isAnnouncementPage ||
        isClubhousePage ||
        isGrillPage ||
        isTeehousePage ||
        isLangerPage ||
        isCouplesPage ||
        isCourseSchedulePage ||
        isHoleInOnePage ||
        isRatesPage ||
        isTournamentRatesPage ||
        isContactUsPage ||
        isCareersPage ||
        isTournamentGalleryPage ||
        isMembershipApplicationPage
    ) {
        // Identify the banner for each page
        // Identify the banner for each page
        const banner = isHomePage
            ? document.querySelector(".main-carousel-wrapper")
            : document.querySelector(".custom-bg");

        function updateBannerHeader() {
            if (!banner) return;

            const bannerBottom = banner.getBoundingClientRect().bottom;
            const headerHeight = header.getBoundingClientRect().height;

            // Keep navbar visible only while the banner remains behind it
            const shouldStick =
                window.scrollY > 0 && bannerBottom > headerHeight;

            header.classList.toggle("sticky", shouldStick);

            mainContent.style.paddingTop =
                (isCoursesPage ||
                    isMembershipPage ||
                    isAnnouncementPage ||
                    isClubhousePage ||
                    isGrillPage ||
                    isTeehousePage ||
                    isLangerPage ||
                    isCouplesPage ||
                    isCourseSchedulePage ||
                    isHoleInOnePage ||
                    isRatesPage ||
                    isTournamentRatesPage ||
                    isContactUsPage ||
                    isCareersPage ||
                    isTournamentGalleryPage ||
                    isMembershipApplicationPage) &&
                shouldStick
                    ? headerHeight + "px"
                    : "0px";
        }

        window.addEventListener("scroll", updateBannerHeader, {
            passive: true,
        });

        window.addEventListener("resize", updateBannerHeader);

        updateBannerHeader();
    } else {
        // Standard sticky behavior for pages without a banner.
        // Announcement detail pages use this branch because they do not
        // render the .custom-bg banner used by the main Announcement page.
        const headerOffset = header.offsetTop;

        function updateStickyHeader() {
            const shouldStick = window.scrollY > headerOffset;
            const headerHeight = header.getBoundingClientRect().height;

            header.classList.toggle("sticky", shouldStick);

            // The Announcement detail page needs space reserved for the
            // fixed header once it becomes sticky, preventing content jump.
            if (isAnnouncementDetailPage) {
                mainContent.style.paddingTop = shouldStick
                    ? `${headerHeight}px`
                    : "0px";
            }
        }

        window.addEventListener("scroll", updateStickyHeader, {
            passive: true,
        });

        window.addEventListener("resize", updateStickyHeader);

        updateStickyHeader();
    }
}
/* ==========================================
   MOBILE SIDEBAR FADE TRANSITION
========================================== */

const mobileSidebar = document.getElementById("mainNavbar");

if (mobileSidebar) {
    // Opening animation
    mobileSidebar.addEventListener("show.bs.collapse", function (event) {
        if (event.target !== this) return;

        this.classList.remove("sidebar-closing");
        this.classList.add("sidebar-opening");
    });

    // Opening animation completed
    mobileSidebar.addEventListener("shown.bs.collapse", function (event) {
        if (event.target !== this) return;

        this.classList.remove("sidebar-opening");
    });

    // Closing animation
    mobileSidebar.addEventListener("hide.bs.collapse", function (event) {
        if (event.target !== this) return;

        this.classList.remove("sidebar-opening");
        this.classList.add("sidebar-closing");
    });

    // Closing animation completed
    mobileSidebar.addEventListener("hidden.bs.collapse", function (event) {
        if (event.target !== this) return;

        this.classList.remove("sidebar-closing");
    });
}
