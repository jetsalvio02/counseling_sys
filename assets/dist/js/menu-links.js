$(document).ready(function () {
  // --- Step 1: Detect current URL (for regular page reloads) ---
  var currentPath = window.location.pathname.replace(/\/$/, ""); // remove trailing slash
  var currentUrl = window.location.origin + currentPath;

  var foundActive = false;

  $("ul.nav-sidebar a").each(function () {
    var href = this.getAttribute("href");
    if (!href || href === "#") return;

    var linkUrl = new URL(href, window.location.origin);
    var linkPath = linkUrl.origin + linkUrl.pathname.replace(/\/$/, "");

    // Check if link matches current page URL
    if (currentUrl === linkPath || currentUrl.startsWith(linkPath)) {
      $(this).addClass("active");

      var parentLi = $(this).closest("ul.nav-treeview").closest("li.nav-item");
      if (parentLi.length) {
        parentLi.addClass("menu-open");
        parentLi.children("a.nav-link").addClass("active");
      }

      // Save in localStorage for persistence
      localStorage.setItem("active-link", href);
      foundActive = true;
    }
  });

  // --- Step 2: If not found by URL, check localStorage (for AJAX / SPA pages) ---
  if (!foundActive) {
    var savedHref = localStorage.getItem("active-link");
    if (savedHref) {
      var savedLink = $("ul.nav-sidebar a[href='" + savedHref + "']");
      if (savedLink.length) {
        savedLink.addClass("active");
        var parentLi = savedLink
          .closest("ul.nav-treeview")
          .closest("li.nav-item");
        if (parentLi.length) {
          parentLi.addClass("menu-open");
          parentLi.children("a.nav-link").addClass("active");
        }
      }
    }
  }

  // --- Step 3: When user clicks a sidebar link, save it ---
  $("ul.nav-sidebar a").on("click", function () {
    var href = $(this).attr("href");
    if (href && href !== "#") {
      localStorage.setItem("active-link", href);
    }
  });
});
