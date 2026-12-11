/**
 * UILibrary theme — front-end behaviour.
 * Mobile nav, gallery search/sort/see-more, preview modal (code fetched
 * over AJAX), copy buttons, and real view/like tracking.
 *
 * Views: opening a component (modal or single page) counts one real view,
 * throttled per browser per day via localStorage.
 * Likes: toggled per browser (remembered in localStorage), synced to the
 * server so everyone sees the total.
 */
(function () {
	"use strict";

	var PAGE_SIZE = 12;
	var STATS_KEY = "uilibrary-stats";
	var ajaxUrl = window.UILIB ? UILIB.ajaxUrl : "/wp-admin/admin-ajax.php";
	var nonce = window.UILIB ? UILIB.nonce : "";

	/* ------------------------------------------------------------------
	 * Per-browser stats (what did *this* visitor like / view)
	 * ---------------------------------------------------------------- */

	function loadStats() {
		try {
			return JSON.parse(localStorage.getItem(STATS_KEY) || "{}");
		} catch (e) {
			return {};
		}
	}

	function saveStats(stats) {
		try {
			localStorage.setItem(STATS_KEY, JSON.stringify(stats));
		} catch (e) { /* storage blocked — fine */ }
	}

	function isLiked(id) {
		var s = loadStats();
		return !!(s[id] && s[id].liked);
	}

	/** true if a view was already counted today for this component. */
	function viewedToday(id) {
		var s = loadStats();
		var today = new Date().toISOString().slice(0, 10);
		return !!(s[id] && s[id].viewedOn === today);
	}

	function markViewed(id) {
		var s = loadStats();
		s[id] = s[id] || {};
		s[id].viewedOn = new Date().toISOString().slice(0, 10);
		saveStats(s);
	}

	function setLiked(id, liked) {
		var s = loadStats();
		s[id] = s[id] || {};
		s[id].liked = liked;
		saveStats(s);
	}

	/* ------------------------------------------------------------------
	 * Server helpers
	 * ---------------------------------------------------------------- */

	function track(id, type, done) {
		var body = new URLSearchParams();
		body.append("action", "uilib_track");
		body.append("nonce", nonce);
		body.append("post_id", id);
		body.append("type", type);
		fetch(ajaxUrl, { method: "POST", body: body })
			.then(function (r) { return r.json(); })
			.then(function (json) {
				if (json && json.success && done) { done(json.data); }
			})
			.catch(function () { /* offline — ignore */ });
	}

	function fetchComponent(id, done) {
		fetch(ajaxUrl + "?action=uilib_component&post_id=" + encodeURIComponent(id))
			.then(function (r) { return r.json(); })
			.then(function (json) {
				if (json && json.success) { done(json.data); }
			})
			.catch(function () { /* ignore */ });
	}

	function formatCount(n) {
		n = parseInt(n, 10) || 0;
		if (n >= 1000) {
			var v = (n / 1000).toFixed(n >= 10000 ? 0 : 1).replace(/\.0$/, "");
			return v + "k";
		}
		return String(n);
	}

	function buildSrcDoc(c) {
		var js = (c.js || "").trim() ? "<script>" + c.js + "<\/script>" : "";
		return "<!DOCTYPE html><html><head><style>" +
			"*{margin:0;padding:0;box-sizing:border-box}html,body{width:100%;height:100%}" +
			"body{background:#0a0a0a;display:flex;align-items:center;justify-content:center;overflow:hidden;font-family:system-ui,sans-serif}" +
			"</style><style>" + (c.css || "") + "</style></head><body>" +
			(c.html || "") + js + "</body></html>";
	}

	function buildSnippet(c) {
		var parts = [
			"<!-- " + c.title + " — UILibrary -->",
			"<style>\n" + (c.css || "") + "\n</style>",
			c.html || ""
		];
		if ((c.js || "").trim()) {
			parts.push("<script>\n" + c.js + "\n<\/script>");
		}
		return parts.join("\n\n");
	}

	function copyText(text, btn) {
		function flash() {
			if (!btn) { return; }
			var label = btn.querySelector("[data-label]");
			var original = label ? label.textContent : "";
			btn.classList.add("is-copied");
			if (label) { label.textContent = "Copied!"; }
			setTimeout(function () {
				btn.classList.remove("is-copied");
				if (label) { label.textContent = original; }
			}, 1600);
		}
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text).then(flash, flash);
		} else {
			var ta = document.createElement("textarea");
			ta.value = text;
			document.body.appendChild(ta);
			ta.select();
			try { document.execCommand("copy"); } catch (e) { /* ignore */ }
			document.body.removeChild(ta);
			flash();
		}
	}

	/* ------------------------------------------------------------------
	 * Mobile navbar
	 * ---------------------------------------------------------------- */

	var burger = document.querySelector("[data-uilib-menu-toggle]");
	var mobileMenu = document.querySelector("[data-uilib-mobile-menu]");
	if (burger && mobileMenu) {
		burger.addEventListener("click", function () {
			var open = mobileMenu.classList.toggle("is-open");
			burger.classList.toggle("is-open", open);
			burger.setAttribute("aria-expanded", open ? "true" : "false");
		});
	}

	/* ------------------------------------------------------------------
	 * Gallery: search / sort / see-more
	 * ---------------------------------------------------------------- */

	var grid = document.querySelector("[data-uilib-grid]");
	var searchInput = document.querySelector("[data-uilib-search]");
	var sortWrap = document.querySelector("[data-uilib-sort]");
	var seeMoreWrap = document.querySelector(".uilib-seemore");
	var seeMoreBtn = document.querySelector("[data-uilib-seemore]");
	var remainingEl = document.querySelector("[data-uilib-remaining]");
	var noResults = document.querySelector("[data-uilib-noresults]");

	var currentSort = "latest";
	var visibleCount = PAGE_SIZE;

	function galleryCards() {
		return grid ? Array.prototype.slice.call(grid.querySelectorAll(".uilib-card")) : [];
	}

	function refreshGallery() {
		if (!grid) { return; }
		var q = searchInput ? searchInput.value.trim().toLowerCase() : "";
		var cards = galleryCards();

		var matched = cards.filter(function (card) {
			if (!q) { return true; }
			var haystack = (card.getAttribute("data-title") || "") + " " +
				(card.getAttribute("data-category") || "") + " " +
				(card.getAttribute("data-keywords") || "");
			return haystack.indexOf(q) !== -1;
		});

		matched.sort(function (a, b) {
			if (currentSort === "views") {
				return (+b.getAttribute("data-views") || 0) - (+a.getAttribute("data-views") || 0);
			}
			if (currentSort === "likes") {
				return (+b.getAttribute("data-likes") || 0) - (+a.getAttribute("data-likes") || 0);
			}
			return (b.getAttribute("data-date") || "").localeCompare(a.getAttribute("data-date") || "");
		});

		cards.forEach(function (card) { card.classList.add("is-hidden"); });

		matched.forEach(function (card, i) {
			grid.appendChild(card); // reorder in DOM
			if (i < visibleCount) { card.classList.remove("is-hidden"); }
		});

		var remaining = matched.length - visibleCount;
		if (seeMoreWrap) {
			seeMoreWrap.classList.toggle("is-hidden", remaining <= 0);
			if (remainingEl) { remainingEl.textContent = remaining > 0 ? "(" + remaining + ")" : ""; }
		}

		if (noResults) {
			if (matched.length === 0 && q) {
				noResults.hidden = false;
				noResults.textContent = "No animations match “" + q + "” — try another keyword.";
			} else {
				noResults.hidden = true;
			}
		}
	}

	if (searchInput) {
		searchInput.addEventListener("input", function () {
			visibleCount = PAGE_SIZE;
			refreshGallery();
		});
	}

	if (sortWrap) {
		var sortToggle = sortWrap.querySelector("[data-uilib-sort-toggle]");
		var sortMenu = sortWrap.querySelector("[data-uilib-sort-menu]");
		var sortLabel = sortWrap.querySelector("[data-uilib-sort-label]");

		sortToggle.addEventListener("click", function () {
			var open = sortWrap.classList.toggle("is-open");
			sortToggle.setAttribute("aria-expanded", open ? "true" : "false");
		});

		document.addEventListener("pointerdown", function (e) {
			if (!sortWrap.contains(e.target)) {
				sortWrap.classList.remove("is-open");
				sortToggle.setAttribute("aria-expanded", "false");
			}
		});

		sortMenu.querySelectorAll("[data-sort]").forEach(function (btn) {
			btn.addEventListener("click", function () {
				currentSort = btn.getAttribute("data-sort");
				visibleCount = PAGE_SIZE;
				sortMenu.querySelectorAll("[data-sort]").forEach(function (b) {
					b.classList.toggle("is-active", b === btn);
				});
				if (sortLabel) { sortLabel.textContent = btn.textContent; }
				sortWrap.classList.remove("is-open");
				refreshGallery();
			});
		});
	}

	if (seeMoreBtn) {
		seeMoreBtn.addEventListener("click", function () {
			visibleCount += PAGE_SIZE;
			refreshGallery();
		});
	}

	if (grid) { refreshGallery(); }

	/* ------------------------------------------------------------------
	 * Card stats: paint per-browser liked hearts
	 * ---------------------------------------------------------------- */

	document.querySelectorAll(".uilib-card").forEach(function (card) {
		var id = card.getAttribute("data-id");
		if (id && isLiked(id)) { card.classList.add("is-liked"); }
	});

	/* ------------------------------------------------------------------
	 * Preview modal
	 * ---------------------------------------------------------------- */

	var modal = document.querySelector("[data-uilib-modal]");
	var current = null; // component data currently in the modal

	function openModal(data) {
		if (!modal) { return; }
		current = data;

		modal.querySelector("[data-uilib-modal-title]").textContent = data.title;
		modal.querySelector("[data-uilib-modal-category]").textContent = data.category;
		modal.querySelector("[data-uilib-modal-link]").setAttribute("href", data.url);
		modal.querySelector("[data-uilib-modal-frame]").setAttribute("srcdoc", buildSrcDoc(data));

		modal.querySelector("[data-uilib-modal-views] [data-count]").textContent = formatCount(data.views);

		var likeBtn = modal.querySelector("[data-uilib-modal-like]");
		likeBtn.querySelector("[data-count]").textContent = formatCount(data.likes);
		likeBtn.classList.toggle("is-liked", isLiked(data.id));
		likeBtn.setAttribute("aria-pressed", isLiked(data.id) ? "true" : "false");

		setTab("html");

		modal.hidden = false;
		document.body.classList.add("uilib-modal-open");
	}

	function closeModal() {
		if (!modal || modal.hidden) { return; }
		modal.hidden = true;
		document.body.classList.remove("uilib-modal-open");
		modal.querySelector("[data-uilib-modal-frame]").setAttribute("srcdoc", "");
		current = null;
	}

	function setTab(tab) {
		if (!modal || !current) { return; }
		var codeEl = modal.querySelector("[data-uilib-modal-code] code");
		var code = current[tab] || "";
		if (tab === "js" && !code.trim()) { code = "// No JavaScript needed for this one"; }
		codeEl.textContent = code;
		modal.querySelectorAll("[data-uilib-tabs] [data-tab]").forEach(function (b) {
			b.classList.toggle("is-active", b.getAttribute("data-tab") === tab);
		});
		modal.querySelector("[data-uilib-modal-code]").setAttribute("data-current-tab", tab);
	}

	if (modal) {
		// Open from any card (thumbnail or title link)
		document.addEventListener("click", function (e) {
			var opener = e.target.closest("[data-uilib-open]");
			if (!opener) { return; }
			var card = opener.closest(".uilib-card");
			if (!card) { return; }
			e.preventDefault();

			var id = card.getAttribute("data-id");
			fetchComponent(id, function (data) {
				// Count one real view per browser per day.
				if (!viewedToday(id)) {
					markViewed(id);
					track(id, "view", function (totals) {
						data.views = totals.views;
						var stat = card.querySelector('[data-count="views"]');
						if (stat) { stat.textContent = formatCount(totals.views); }
						card.setAttribute("data-views", totals.views);
						if (current && current.id === data.id) {
							modal.querySelector("[data-uilib-modal-views] [data-count]").textContent = formatCount(totals.views);
						}
					});
				}
				openModal(data);
			});
		});

		modal.addEventListener("click", function (e) {
			if (e.target === modal) { closeModal(); }
		});
		modal.querySelector("[data-uilib-modal-close]").addEventListener("click", closeModal);
		document.addEventListener("keydown", function (e) {
			if (e.key === "Escape") { closeModal(); }
		});

		modal.querySelectorAll("[data-uilib-tabs] [data-tab]").forEach(function (btn) {
			btn.addEventListener("click", function () { setTab(btn.getAttribute("data-tab")); });
		});

		modal.querySelector("[data-uilib-modal-copy]").addEventListener("click", function () {
			if (!current) { return; }
			var tab = modal.querySelector("[data-uilib-modal-code]").getAttribute("data-current-tab") || "html";
			copyText(current[tab] || "", this);
		});

		// Modal like button
		modal.querySelector("[data-uilib-modal-like]").addEventListener("click", function () {
			if (!current) { return; }
			var id = current.id;
			var liked = !isLiked(id);
			setLiked(id, liked);
			var btn = this;
			btn.classList.toggle("is-liked", liked);
			btn.setAttribute("aria-pressed", liked ? "true" : "false");
			track(id, liked ? "like" : "unlike", function (totals) {
				btn.querySelector("[data-count]").textContent = formatCount(totals.likes);
				var card = document.querySelector('.uilib-card[data-id="' + id + '"]');
				if (card) {
					card.setAttribute("data-likes", totals.likes);
					card.classList.toggle("is-liked", liked);
					var stat = card.querySelector('[data-count="likes"]');
					if (stat) { stat.textContent = formatCount(totals.likes); }
				}
			});
		});
	}

	/* ------------------------------------------------------------------
	 * Card quick-copy button (fetches code, builds ready-to-paste snippet)
	 * ---------------------------------------------------------------- */

	document.querySelectorAll("[data-uilib-copy-card]").forEach(function (btn) {
		btn.addEventListener("click", function (e) {
			e.stopPropagation();
			var card = btn.closest(".uilib-card");
			if (!card) { return; }
			fetchComponent(card.getAttribute("data-id"), function (data) {
				copyText(buildSnippet(data), btn);
			});
		});
	});

	/* ------------------------------------------------------------------
	 * Single component page: copy buttons + like button
	 * ---------------------------------------------------------------- */

	document.querySelectorAll("[data-uilib-copy-pre]").forEach(function (btn) {
		btn.addEventListener("click", function () {
			var pre = document.getElementById(btn.getAttribute("data-uilib-copy-pre"));
			if (pre) { copyText(pre.textContent, btn); }
		});
	});

	document.querySelectorAll("[data-uilib-like]").forEach(function (btn) {
		var id = btn.getAttribute("data-id");
		if (isLiked(id)) {
			btn.classList.add("is-liked");
			btn.setAttribute("aria-pressed", "true");
		}
		btn.addEventListener("click", function () {
			var liked = !isLiked(id);
			setLiked(id, liked);
			btn.classList.toggle("is-liked", liked);
			btn.setAttribute("aria-pressed", liked ? "true" : "false");
			track(id, liked ? "like" : "unlike", function (totals) {
				var stat = btn.querySelector("[data-count]");
				if (stat) { stat.textContent = formatCount(totals.likes); }
			});
		});
	});
})();
