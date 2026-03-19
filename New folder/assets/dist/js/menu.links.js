$(document).ready(function () {
  var currentUrl = window.location.href;
  var bestMatch = null;
  var bestMatchLength = 0;

  // Step 1: Find the best (longest) matching link
  $("ul.nav-sidebar a").each(function () {
    var linkUrl = this.href;

    if (currentUrl === linkUrl || currentUrl.indexOf(linkUrl) === 0) {
      if (linkUrl.length > bestMatchLength) {
        bestMatch = $(this);
        bestMatchLength = linkUrl.length;
      }
    }
  });

  // Step 2: Apply active classes only to the best match
  if (bestMatch) {
    bestMatch.addClass("active");

    // Handle parent .menu-open and parent link .active
    var parentLi = bestMatch.closest("ul.nav-treeview").closest("li.nav-item");
    if (parentLi.length) {
      parentLi.addClass("menu-open");
      parentLi.children("a.nav-link").addClass("active");
    }
  }
});
