(function () {
  if (typeof bootstrap === "undefined") {
    return;
  }

  function syncStars(group, value) {
    group
      .querySelectorAll(".ulasan-modal-tema__bintang-btn")
      .forEach(function (btn) {
        var itemValue = Number(btn.getAttribute("data-value") || "0");
        var aktif = itemValue <= value;
        btn.classList.toggle("is-on", aktif);
        btn.setAttribute("aria-pressed", aktif ? "true" : "false");
        var icon = btn.querySelector("i");
        if (icon) {
          icon.className = aktif ? "bi bi-star-fill" : "bi bi-star";
        }
      });
    var target = group.getAttribute("data-target");
    var row = group.closest(".ulasan-modal-tema__aspek-item");
    var valueNode =
      row && target
        ? row.querySelector(
            '[data-bintang-nilai][data-target="' + target + '"]',
          )
        : null;
    if (valueNode) {
      valueNode.textContent =
        value > 0 ? String(value) + "/5 dipilih" : "Belum dipilih";
    }
  }

  function initModal(modalRoot) {
    var form = modalRoot.querySelector("[data-ulasan-modal-form]");
    if (!form) {
      return;
    }
    var submitButton = form.querySelector('button[type="submit"]');
    var ratingGroups = [];

    function isRatingComplete(input) {
      var value = Number(input.value || "0");
      return value >= 1 && value <= 5;
    }

    function setGroupInvalidState(group, invalid) {
      var row = group.closest(".ulasan-modal-tema__aspek-item");
      if (!row) {
        return;
      }
      row.classList.toggle("is-invalid-rating", invalid);
      var errorNode = row.querySelector("[data-bintang-error]");
      if (errorNode) {
        errorNode.hidden = !invalid;
      }
      group.setAttribute("aria-invalid", invalid ? "true" : "false");
    }

    function syncSubmitState() {
      if (!submitButton || ratingGroups.length === 0) {
        return;
      }
      var canSubmit = ratingGroups.every(function (entry) {
        return isRatingComplete(entry.input);
      });
      submitButton.disabled = !canSubmit;
    }

    function syncFromInputValues() {
      ratingGroups.forEach(function (entry) {
        var value = Number(entry.input.value || "0");
        syncStars(entry.group, value);
        setGroupInvalidState(entry.group, !isRatingComplete(entry.input));
      });
      syncSubmitState();
    }

    modalRoot
      .querySelectorAll("[data-bintang-group]")
      .forEach(function (group) {
        var target = group.getAttribute("data-target");
        var row = group.closest(".ulasan-modal-tema__aspek-item");
        var input =
          row && target
            ? row.querySelector('input[name="' + target + '"]')
            : null;
        if (!input) {
          return;
        }
        ratingGroups.push({ group: group, input: input });

        group
          .querySelectorAll(".ulasan-modal-tema__bintang-btn")
          .forEach(function (btn) {
            btn.addEventListener("click", function () {
              var value = Number(btn.getAttribute("data-value") || "0");
              input.value = value > 0 ? String(value) : "";
              syncStars(group, value);
              setGroupInvalidState(group, !isRatingComplete(input));
              syncSubmitState();
            });
          });
      });

    form.addEventListener("submit", function (event) {
      var firstInvalidButton = null;
      ratingGroups.forEach(function (entry) {
        var invalid = !isRatingComplete(entry.input);
        setGroupInvalidState(entry.group, invalid);
        if (invalid && !firstInvalidButton) {
          firstInvalidButton = entry.group.querySelector(
            ".ulasan-modal-tema__bintang-btn",
          );
        }
      });
      syncSubmitState();
      if (firstInvalidButton) {
        event.preventDefault();
        firstInvalidButton.focus();
      }
    });

    modalRoot.addEventListener("show.bs.modal", function (event) {
      var trigger = event.relatedTarget;
      var redirectInput = form.querySelector(
        "[data-ulasan-modal-redirect-input]",
      );
      var defaultRedirect = redirectInput ? redirectInput.defaultValue : "";
      form.reset();
      syncFromInputValues();

      if (redirectInput && trigger && trigger.getAttribute) {
        var redirect = trigger.getAttribute("data-ulasan-redirect");
        redirectInput.value =
          redirect && redirect.trim() !== "" ? redirect : defaultRedirect;
      }
    });

    syncFromInputValues();
  }

  document.querySelectorAll(".ulasan-modal-tema").forEach(function (modalRoot) {
    initModal(modalRoot);
  });

  document.querySelectorAll(".ulasan-modal-tema").forEach(function (modalRoot) {
    if (modalRoot.getAttribute("data-ulasan-modal-auto-open") !== "true") {
      return;
    }
    var instance = bootstrap.Modal.getOrCreateInstance(modalRoot);
    instance.show();
  });

  document.addEventListener("click", function (event) {
    var trigger =
      event.target instanceof Element
        ? event.target.closest("[data-ulasan-open-modal]")
        : null;
    if (!trigger) {
      return;
    }
    event.preventDefault();
    var targetId = trigger.getAttribute("data-ulasan-modal-target");
    if (!targetId) {
      return;
    }
    var modalEl = document.getElementById(targetId);
    if (!modalEl) {
      return;
    }
    var instance = bootstrap.Modal.getOrCreateInstance(modalEl);
    instance.show(trigger);
  });
})();
