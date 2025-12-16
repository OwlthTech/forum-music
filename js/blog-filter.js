jQuery(document).ready(function ($) {
  // Handle search form submission
  $(document).on("submit", ".subscribe-form form", function (e) {
    e.preventDefault();

    var searchTerm = $(this).find('input[name="s"]').val();
    var currentCategory = getUrlParameter("cat") || 0;

    // Update URL and reload with search + category
    var newUrl = updateUrlParameters({
      s: searchTerm,
      cat: currentCategory,
      paged: 1,
    });

    window.location.href = newUrl;
  });

  // Handle category clicks
  $(document).on("click", ".sidebar-category a", function (e) {
    e.preventDefault();

    var categoryId = $(this).data("category-id") || 0;
    var currentSearch = getUrlParameter("s") || "";

    // Update URL with category + search
    var newUrl = updateUrlParameters({
      cat: categoryId,
      s: currentSearch,
      paged: 1,
    });

    window.location.href = newUrl;
  });

  // Helper function to get URL parameters
  function getUrlParameter(name) {
    name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
    var regex = new RegExp("[\\?&]" + name + "=([^&#]*)");
    var results = regex.exec(location.search);
    return results === null
      ? ""
      : decodeURIComponent(results[1].replace(/\+/g, " "));
  }

  // Helper function to update URL parameters
  function updateUrlParameters(params) {
    var url = new URL(window.location.href);

    // Clear paged parameter first
    url.searchParams.delete("paged");

    // Update parameters
    Object.keys(params).forEach(function (key) {
      if (params[key] && params[key] !== "" && params[key] !== "0") {
        url.searchParams.set(key, params[key]);
      } else {
        url.searchParams.delete(key);
      }
    });

    return url.toString();
  }
});
