$(function () {
    const currentPath = window.location.pathname;

    $(".navbar-nav .nav-link").each(function () {
        const href = $(this).attr("href");

        // skip if href is missing or not a real URL (e.g. "#")
        if (!href || href === "#") return;

        const linkPath = new URL(href, window.location.origin).pathname;

        if (linkPath !== "/" && currentPath.startsWith(linkPath)) {
            $(this).addClass("active");
        } else if (linkPath === "/" && currentPath === "/") {
            $(this).addClass("active");
        }
    });
    // ── Active footer links ──
    $(".footer-bottom .socials a, footer ul li a").each(function () {
        const href = $(this).attr("href");

        if (!href || href === "#") return;

        const linkPath = new URL(href, window.location.origin).pathname;

        if (linkPath !== "/" && currentPath.startsWith(linkPath)) {
            $(this).addClass("active");
        } else if (linkPath === "/" && currentPath === "/") {
            $(this).addClass("active");
        }
    });

    const consentKey = "namma_cookie_consent";

    $(".search-tab").on("click", function () {
        const $tabGroup = $(this).closest(".search-tabs");

        if ($tabGroup.length) {
            $tabGroup.find(".search-tab").removeClass("active");
        } else {
            $(".search-tab").removeClass("active");
        }

        $(this).addClass("active");
    });

    // if ("IntersectionObserver" in window) {
    //     const obs = new IntersectionObserver(
    //         (entries) => {
    //             entries.forEach((entry, index) => {
    //                 if (entry.isIntersecting) {
    //                     setTimeout(
    //                         () => $(entry.target).addClass("vis"),
    //                         index * 70,
    //                     );
    //                     obs.unobserve(entry.target);
    //                 }
    //             });
    //         },
    //         {
    //             threshold: 0.08,
    //         },
    //     );

    //     $(".fu").each(function () {
    //         obs.observe(this);
    //     });
    // } else {
    //     $(".fu").addClass("vis");
    // }

    var fuObserver = null;

    if ("IntersectionObserver" in window) {
        fuObserver = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry, i) {
                    if (entry.isIntersecting) {
                        setTimeout(function () {
                            $(entry.target).addClass("vis");
                        }, i * 70);
                        fuObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08 },
        );

        // Observe all static .fu elements on page load
        $(".fu").each(function () {
            fuObserver.observe(this);
        });
    } else {
        $(".fu").addClass("vis");
    }

    /**
     * window.revealFu($context, stagger?)
     *
     * Animates all .fu descendants of $context (or $context itself if it has
     * .fu). Stagger is the delay increment in ms between items (default 60).
     * Call this after injecting any dynamic HTML that contains .fu elements.
     *
     * Usage:
     *   window.revealFu($('#questionsContainer'), 60);
     *   window.revealFu($('#blog-container'), 80);
     *   window.revealFu($('#blogCommentList'), 40);
     */
    window.revealFu = function ($context, stagger) {
        stagger = stagger === undefined ? 60 : stagger;

        var $targets = $context.jquery ? $context : $($context);
        if (!$targets.hasClass("fu")) {
            $targets = $targets.find(".fu");
        }

        $targets.each(function (i) {
            var $el = $(this);
            $el.removeClass("vis");
            if (stagger) {
                $el.css("--fu-delay", (i * stagger) / 1000 + "s");
            }
            if (fuObserver) {
                fuObserver.observe(this);
            } else {
                $el.addClass("vis");
            }
        });
    };

    const $consentModal = $("#cookieConsentModal");
    if ($consentModal.length && !window.localStorage.getItem(consentKey)) {
        $consentModal.addClass("show").attr("aria-hidden", "false");
    }

    $(document).on("click", "[data-cookie-consent]", function () {
        const preference = $(this).data("cookie-consent");

        if (!preference) {
            return;
        }

        window.localStorage.setItem(consentKey, preference);
        $("#cookieConsentModal")
            .removeClass("show")
            .attr("aria-hidden", "true");
    });

    const storedConsent = window.localStorage.getItem(consentKey);
    const $cookieChoiceCard = $("[data-cookie-choice-card]");
    if (storedConsent && $cookieChoiceCard.length) {
        $cookieChoiceCard.hide();
    }

    $(document).on("click", "[data-cookie-consent-page]", function () {
        const preference = $(this).data("cookie-consent-page");

        if (!preference) {
            return;
        }

        window.localStorage.setItem(consentKey, preference);
        $("[data-cookie-choice-card]").hide();
    });

    const $categorySearch = $("#categorySearch");
    const $categoryItems = $(".category-item");
    const $categoryEmptyState = $("#categoryEmptyState");

    if (
        $categorySearch.length &&
        $categoryItems.length &&
        $categoryEmptyState.length
    ) {
        const updateCategories = function () {
            const term = $.trim($categorySearch.val()).toLowerCase();
            let visible = 0;

            $categoryItems.each(function () {
                const name = ($(this).data("category-name") || "")
                    .toString()
                    .toLowerCase();
                const match = name.indexOf(term) !== -1;

                $(this).toggle(match);

                if (match) {
                    visible += 1;
                }
            });

            $categoryEmptyState.toggleClass("show", visible === 0);
        };

        $categorySearch.on("input", updateCategories);
    }

    $(document).on("click", ".faq-question", function () {
        $(this).closest(".faq-item").toggleClass("active");
    });

    const getShareHref = function (platform, title, url) {
        const encodedTitle = encodeURIComponent(title || "");
        const encodedUrl = encodeURIComponent(url || window.location.href);

        if (platform === "whatsapp") {
            return (
                "https://wa.me/?text=" +
                encodeURIComponent(
                    (title || "") + " " + (url || window.location.href),
                )
            );
        }

        if (platform === "telegram") {
            return (
                "https://t.me/share/url?url=" +
                encodedUrl +
                "&text=" +
                encodedTitle
            );
        }

        if (platform === "facebook") {
            return "https://www.facebook.com/sharer/sharer.php?u=" + encodedUrl;
        }

        if (platform === "x") {
            return (
                "https://twitter.com/intent/tweet?url=" +
                encodedUrl +
                "&text=" +
                encodedTitle
            );
        }

        if (platform === "linkedin") {
            return (
                "https://www.linkedin.com/sharing/share-offsite/?url=" +
                encodedUrl
            );
        }

        if (platform === "email") {
            return "mailto:?subject=" + encodedTitle + "&body=" + encodedUrl;
        }

        return url || window.location.href;
    };

    const hydrateBlogSharePopup = function ($shell) {
        const title = $shell.data("share-title") || "";
        const url = $shell.data("share-url") || window.location.href;

        $shell.find("[data-share-platform]").each(function () {
            const platform = $(this).data("share-platform");
            $(this).attr("href", getShareHref(platform, title, url));
        });

        $shell.find("[data-copy-link]").attr("data-copy-link", url);
    };

    $(document).on("click", "[data-blog-share-toggle]", function (event) {
        event.preventDefault();
        event.stopPropagation();

        const $shell = $(this).closest(".blog-card-shell");
        const $popup = $shell.find("[data-blog-share-popup]");
        const isOpen = $popup.hasClass("show");

        $("[data-blog-share-popup]").removeClass("show");

        if (isOpen) {
            return;
        }

        hydrateBlogSharePopup($shell);
        $popup.addClass("show");
    });

    $(document).on("click", "[data-copy-link]", function (event) {
        event.preventDefault();
        event.stopPropagation();

        const $button = $(this);
        const link = $button.attr("data-copy-link") || window.location.href;
        const resetLabel = function () {
            window.setTimeout(function () {
                $button.text("Copy Link");
            }, 1400);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(link).then(function () {
                $button.text("Copied");
                resetLabel();
            });
            return;
        }

        const $temp = $("<input>").val(link).appendTo("body").trigger("select");
        document.execCommand("copy");
        $temp.remove();
        $button.text("Copied");
        resetLabel();
    });

    $(document).on("click", function (event) {
        if (!$(event.target).closest(".blog-card-shell").length) {
            $("[data-blog-share-popup]").removeClass("show");
        }
    });

    $(document).on("click", ".forum-ask-toggle", function () {
        const targetId = $(this).data("target");
        const $card = $("#" + targetId);

        if (!$card.length) {
            return;
        }

        $card.prop("hidden", false);
        $card.find("input, textarea, select").first().trigger("focus");
    });

    $(document).on("click", ".forum-ask-close", function () {
        const targetId = $(this).data("target");
        const $card = $("#" + targetId);

        if (!$card.length) {
            return;
        }

        $card.prop("hidden", true);
    });

    $(document).on("click", ".forum-answer-toggle", function () {
        const targetId = $(this).data("target");
        const $form = $("#" + targetId);

        if (!$form.length) {
            return;
        }

        $form.toggleClass("show");

        if ($form.hasClass("show")) {
            $form.find("textarea").trigger("focus");
        }
    });

    $(document).on("click", ".forum-answer-cancel", function () {
        const targetId = $(this).data("target");
        const $form = $("#" + targetId);

        if ($form.length) {
            $form.removeClass("show");
        }
    });

    $(document).on("click", "[data-register-tab]", function () {
        const target = $(this).data("register-tab");

        $("[data-register-tab]").removeClass("active");
        $("[data-register-pane]").removeClass("active");

        $(this).addClass("active");
        $("[data-register-pane='" + target + "']").addClass("active");
    });
});
