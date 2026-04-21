(() => {
  const page = document.querySelector("[data-galeri-page]");
  const root = document.getElementById("galeri-grid");
  if (!root || !page) {
    return;
  }

  const html = document.documentElement;
  const lightbox = document.getElementById("galeri-lightbox");
  const lightboxImg = document.getElementById("galeri-lightbox-img");
  const closeBtn = lightbox?.querySelector("[data-galeri-close]") || null;
  const prevBtn = lightbox?.querySelector("[data-galeri-prev]") || null;
  const nextBtn = lightbox?.querySelector("[data-galeri-next]") || null;
  const counterEl = lightbox?.querySelector("[data-galeri-counter]") || null;
  const panelEl = lightbox?.querySelector("[data-galeri-dialog-panel]") || null;
  const motionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
  const cards = Array.from(root.querySelectorAll("[data-galeri-card]"));
  const galleryPool = cards.map((card) => ({
    src: card.getAttribute("data-galeri-src") || "",
    alt: card.getAttribute("data-galeri-alt") || "Foto galeri Big Golf",
  }));

  if (cards.length === 0 || galleryPool.length === 0) {
    return;
  }

  let indeksAktif = 0;
  let fokusSebelumnya = null;
  let touchStartX = null;
  let touchEndX = null;

  const jalankanAnimasiMasuk = () => {
    page.classList.add("galeri-laman--masuk");
    const observer = new IntersectionObserver(
      (entries, observerRef) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observerRef.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.2 },
    );

    cards.forEach((card) => observer.observe(card));
  };

  const perbaruiCounter = () => {
    if (!(counterEl instanceof HTMLElement)) {
      return;
    }
    counterEl.textContent = `${indeksAktif + 1}/${galleryPool.length}`;
  };

  const preloadTetangga = () => {
    if (galleryPool.length < 2) {
      return;
    }
    const prev = (indeksAktif - 1 + galleryPool.length) % galleryPool.length;
    const next = (indeksAktif + 1) % galleryPool.length;
    [prev, next].forEach((idx) => {
      const img = new Image();
      img.src = galleryPool[idx].src;
    });
  };

  const tampilkanLightbox = (index) => {
    if (!lightbox || !lightboxImg || galleryPool.length === 0) {
      return;
    }
    indeksAktif =
      ((index % galleryPool.length) + galleryPool.length) % galleryPool.length;
    const image = galleryPool[indeksAktif];
    lightboxImg.src = image.src;
    lightboxImg.alt = image.alt;
    perbaruiCounter();
    preloadTetangga();
  };

  const trapFocus = (event) => {
    if (event.key !== "Tab" || !lightbox || !lightbox.open) {
      return;
    }

    const focusable = Array.from(
      lightbox.querySelectorAll(
        'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])',
      ),
    ).filter((el) => !el.hasAttribute("disabled"));
    if (focusable.length === 0) {
      return;
    }
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  };

  const setDokumenInert = (isOpen) => {
    const main = document.querySelector("main");
    const header = document.querySelector("header");
    const footer = document.querySelector("footer");
    [main, header, footer].forEach((el) => {
      if (!(el instanceof HTMLElement) || el.contains(lightbox)) {
        return;
      }
      if (isOpen) {
        el.setAttribute("inert", "");
        el.setAttribute("aria-hidden", "true");
      } else {
        el.removeAttribute("inert");
        el.removeAttribute("aria-hidden");
      }
    });
  };

  const bukaLightbox = (index, triggerEl) => {
    if (!lightbox || !lightboxImg) {
      return;
    }
    fokusSebelumnya = triggerEl;
    tampilkanLightbox(index);
    if (typeof lightbox.showModal === "function") {
      lightbox.showModal();
    } else {
      lightbox.setAttribute("open", "open");
      html.classList.add("galeri-lightbox-fallback-open");
    }
    setDokumenInert(true);
    const closeButton = lightbox.querySelector(".galeri-lightbox__tutup");
    if (closeButton instanceof HTMLElement) {
      closeButton.focus();
    }
  };

  const tutupLightbox = () => {
    if (!lightbox || !lightboxImg) {
      return;
    }
    if (typeof lightbox.close === "function" && lightbox.open) {
      lightbox.close();
    } else {
      lightbox.removeAttribute("open");
      html.classList.remove("galeri-lightbox-fallback-open");
    }
    setDokumenInert(false);
    lightboxImg.src = "";
    lightboxImg.alt = "";
    if (fokusSebelumnya instanceof HTMLElement) {
      fokusSebelumnya.focus();
    }
  };

  const keFotoSelanjutnya = () => tampilkanLightbox(indeksAktif + 1);
  const keFotoSebelumnya = () => tampilkanLightbox(indeksAktif - 1);

  const saatPerubahanMotion = () => {
    if (motionQuery.matches) {
      page.classList.add("galeri-laman--motion-off");
      return;
    }
    page.classList.remove("galeri-laman--motion-off");
  };

  if (typeof motionQuery.addEventListener === "function") {
    motionQuery.addEventListener("change", saatPerubahanMotion);
  } else if (typeof motionQuery.addListener === "function") {
    motionQuery.addListener(saatPerubahanMotion);
  }

  root.addEventListener("click", (event) => {
    const target = event.target;
    if (!(target instanceof Element)) {
      return;
    }
    const tombol = target.closest("[data-galeri-open]");
    if (!(tombol instanceof HTMLButtonElement)) {
      return;
    }
    const indexAttr = tombol.getAttribute("data-galeri-index");
    const parsedIndex = Number.parseInt(indexAttr || "0", 10);
    bukaLightbox(Number.isNaN(parsedIndex) ? 0 : parsedIndex, tombol);
  });

  if (lightbox) {
    if (closeBtn instanceof HTMLElement) {
      closeBtn.addEventListener("click", tutupLightbox);
    }
    if (prevBtn instanceof HTMLElement) {
      prevBtn.addEventListener("click", keFotoSebelumnya);
    }
    if (nextBtn instanceof HTMLElement) {
      nextBtn.addEventListener("click", keFotoSelanjutnya);
    }
    lightbox.addEventListener("click", (event) => {
      const target = event.target;
      if (target === lightbox) {
        tutupLightbox();
      }
    });
    if (panelEl instanceof HTMLElement) {
      panelEl.addEventListener("click", (event) => {
        if (event.target === panelEl) {
          tutupLightbox();
        }
      });
    }
    lightbox.addEventListener("close", () => {
      html.classList.remove("galeri-lightbox-fallback-open");
      setDokumenInert(false);
    });
    lightbox.addEventListener("cancel", (event) => {
      event.preventDefault();
      tutupLightbox();
    });
    lightbox.addEventListener(
      "touchstart",
      (event) => {
        const sentuhan = event.changedTouches[0];
        touchStartX = sentuhan ? sentuhan.screenX : null;
        touchEndX = null;
      },
      { passive: true },
    );
    lightbox.addEventListener(
      "touchend",
      (event) => {
        const sentuhan = event.changedTouches[0];
        touchEndX = sentuhan ? sentuhan.screenX : null;
        if (touchStartX === null || touchEndX === null) {
          return;
        }
        const delta = touchStartX - touchEndX;
        if (Math.abs(delta) < 44) {
          return;
        }
        if (delta > 0) {
          keFotoSelanjutnya();
        } else {
          keFotoSebelumnya();
        }
      },
      { passive: true },
    );
  }

  document.addEventListener("keydown", (event) => {
    if (!lightbox || !lightbox.open) {
      return;
    }
    if (event.key === "Escape") {
      event.preventDefault();
      tutupLightbox();
      return;
    }
    if (event.key === "ArrowRight") {
      event.preventDefault();
      keFotoSelanjutnya();
      return;
    }
    if (event.key === "ArrowLeft") {
      event.preventDefault();
      keFotoSebelumnya();
      return;
    }
    if (event.key === "Home") {
      event.preventDefault();
      tampilkanLightbox(0);
      return;
    }
    if (event.key === "End") {
      event.preventDefault();
      tampilkanLightbox(galleryPool.length - 1);
      return;
    }
    trapFocus(event);
  });

  requestAnimationFrame(jalankanAnimasiMasuk);
  saatPerubahanMotion();
})();
