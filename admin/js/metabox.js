jQuery(document).ready(function ($) {
  // Prevent multiple initializations
  if (window.repeaterInitialized) {
    return;
  }

  window.repeaterInitialized = true;

  // Initialize existing repeaters on page load
  initializeRepeaters();

  function initializeRepeaters() {
    $(".repeater-container").each(function () {
      updateRepeaterControls($(this));
    });
  }

  // Add new repeater item with TinyMCE support
  $(document).on("click", ".add-repeater-item", function (e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    var button = $(this);

    // Prevent multiple clicks
    if (button.hasClass("processing")) {
      return false;
    }

    button.addClass("processing");
    var container = button.closest(".repeater-container");
    var maxItems = container.data("max");
    var currentItems = container.find(
      ".repeater-item:not(.repeater-template)"
    ).length;

    // Check max limit
    if (
      maxItems !== false &&
      maxItems !== "false" &&
      currentItems >= parseInt(maxItems)
    ) {
      alert("Maximum " + maxItems + " items allowed.");
      button.removeClass("processing");
      return false;
    }

    // Find template to clone
    var template = container.find(".repeater-template").first();
    if (template.length === 0) {
      alert("No template available for cloning.");
      button.removeClass("processing");
      return false;
    }

    var newIndex = currentItems;
    var newItem = template.clone(false);

    // Configure the new item
    configureNewItem(newItem, newIndex);

    // Insert before template
    template.before(newItem);

    // Initialize TinyMCE for the new item
    initializeTinyMCEInItem(newItem, newIndex);

    // Update controls
    setTimeout(function () {
      updateRepeaterControls(container);
      button.removeClass("processing");
    }, 100);
  });

  // Remove repeater item with TinyMCE cleanup
  $(document).on("click", ".remove-repeater-item", function (e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    var button = $(this);
    if (button.hasClass("processing")) {
      return false;
    }

    var item = button.closest(".repeater-item");

    // Don't allow removal of template items
    if (item.hasClass("repeater-template")) {
      return false;
    }

    var container = item.closest(".repeater-container");

    if (confirm("Are you sure you want to remove this item?")) {
      button.addClass("processing");

      // Remove TinyMCE instances before removing the item
      removeTinyMCEFromItem(item);

      // Remove the item
      item.remove();

      setTimeout(function () {
        reindexRepeaterItems(container);
        updateRepeaterControls(container);
      }, 50);
    }
  });

  // NEW: Initialize TinyMCE in a repeater item
  function initializeTinyMCEInItem(item, index) {
    item.find(".tinymce-field").each(function () {
      var textarea = $(this);
      var fieldName = textarea.attr("name");

      if (!fieldName) return;

      // Generate unique editor ID
      var editorId = fieldName
        .replace(/\[/g, "_")
        .replace(/\]/g, "_")
        .replace(/__+/g, "_")
        .replace(/_$/, "")
        .replace(/^_/, "");

      // Add unique timestamp to ensure uniqueness
      editorId =
        editorId + "_" + Date.now() + "_" + Math.floor(Math.random() * 10000);

      textarea.attr("id", editorId);
      textarea.removeClass("tinymce-field"); // Remove class to prevent re-initialization

      // Check if TinyMCE is available
      if (typeof tinymce !== "undefined") {
        // Remove any existing instance with this ID (safety check)
        var existingEditor = tinymce.get(editorId);
        if (existingEditor) {
          existingEditor.remove();
        }

        // Initialize TinyMCE with proper settings
        setTimeout(function () {
          tinymce.init({
            selector: "#" + editorId,
            menubar: false,
            statusbar: false,
            toolbar:
              "bold italic underline | link unlink | bullist numlist | blockquote",
            plugins: "link lists",
            height: 200,
            branding: false,
            setup: function (editor) {
              editor.on("change", function () {
                editor.save();
              });
              editor.on("blur", function () {
                editor.save();
              });
            },
          });
        }, 150); // Small delay to ensure DOM is ready
      } else {
        console.warn("TinyMCE not available for editor:", editorId);
      }
    });
  }

  // NEW: Remove TinyMCE instances from an item
  function removeTinyMCEFromItem(item) {
    item.find("textarea").each(function () {
      var editorId = $(this).attr("id");
      if (editorId && typeof tinymce !== "undefined") {
        var editor = tinymce.get(editorId);
        if (editor) {
          try {
            editor.remove();
          } catch (e) {
            console.warn("Error removing TinyMCE editor:", editorId, e);
          }
        }
      }
    });
  }

  // Configure new repeater item
  function configureNewItem(newItem, newIndex) {
    newItem.removeClass("repeater-template");
    newItem.addClass("repeater-item-active");
    newItem.attr("data-index", newIndex);
    newItem.show();

    // Update field names and clear values
    updateFieldsInNewItem(newItem, newIndex);

    // Reset image fields
    resetImageFields(newItem);

    // Update item title
    newItem.find(".repeater-item-title").text("Item " + (newIndex + 1));

    // Ensure remove button is visible and functional
    var removeBtn = newItem.find(".remove-repeater-item");
    removeBtn.show().removeClass("processing").prop("disabled", false);
  }

  // Update field names and IDs in new item
  function updateFieldsInNewItem(newItem, newIndex) {
    newItem.find("input, textarea, select").each(function () {
      var $field = $(this);
      var name = $field.attr("name");

      if (name) {
        // Replace negative indices (template) or existing numeric index
        var newName = name.replace(/\[-?\d+\]/, "[" + newIndex + "]");
        $field.attr("name", newName);

        // Don't set ID for tinymce-field - it will be set during TinyMCE initialization
        if (!$field.hasClass("tinymce-field")) {
          var newId = newName
            .replace(/[\[\]]/g, "_")
            .replace(/__+/g, "_")
            .replace(/_$/, "");
          $field.attr("id", newId);
        }

        // Clear values except for default classes
        if (
          !$field.hasClass("default-value") &&
          !$field.attr("name").includes("bg_class")
        ) {
          if ($field.is(":checkbox") || $field.is(":radio")) {
            $field.prop("checked", false);
          } else {
            $field.val("");
          }
        }
      }
    });

    // Update labels
    newItem.find("label[for]").each(function () {
      var $label = $(this);
      var forAttr = $label.attr("for");
      if (forAttr) {
        var newFor = forAttr
          .replace(/[\[\]]/g, "_")
          .replace(/__+/g, "_")
          .replace(/_$/, "");
        $label.attr("for", newFor);
      }
    });
  }

  // Reset image fields in new item
  function resetImageFields(item) {
    item.find(".image-preview").html("").hide();
    item
      .find(".upload-image-button, .select-image-btn")
      .text("Select Image")
      .removeClass("uploading processing")
      .prop("disabled", false);
    item.find(".remove-image-button, .remove-image-btn").hide();

    // Clear image-related hidden inputs
    item.find('input[type="hidden"]').each(function () {
      var name = $(this).attr("name");
      if (
        name &&
        (name.includes("image") ||
          name.includes("logo") ||
          name.includes("icon"))
      ) {
        $(this).val("");
      }
    });
  }

  // Reindex all repeater items with TinyMCE re-initialization
  function reindexRepeaterItems(container) {
    container
      .find(".repeater-item:not(.repeater-template)")
      .each(function (index) {
        var $item = $(this);
        $item.attr("data-index", index);
        $item.find(".repeater-item-title").text("Item " + (index + 1));

        // Update all field names with new index
        $item.find("input, textarea, select").each(function () {
          var $field = $(this);
          var name = $field.attr("name");

          if (name) {
            var newName = name.replace(/\[-?\d+\]/, "[" + index + "]");
            $field.attr("name", newName);

            // Handle TinyMCE editors
            if ($field.is("textarea")) {
              var oldId = $field.attr("id");

              // Check if this textarea has a TinyMCE editor
              if (oldId && typeof tinymce !== "undefined") {
                var oldEditor = tinymce.get(oldId);

                if (oldEditor) {
                  // Save content and remove old editor
                  var content = oldEditor.getContent();

                  try {
                    oldEditor.remove();
                  } catch (e) {
                    console.warn("Error removing editor during reindex:", e);
                  }

                  $field.val(content);

                  // Generate new ID
                  var newId =
                    newName
                      .replace(/[\[\]]/g, "_")
                      .replace(/__+/g, "_")
                      .replace(/_$/, "") +
                    "_" +
                    Date.now() +
                    "_" +
                    index;

                  $field.attr("id", newId);

                  // Reinitialize TinyMCE with new ID
                  setTimeout(function () {
                    tinymce.init({
                      selector: "#" + newId,
                      menubar: false,
                      statusbar: false,
                      toolbar:
                        "bold italic underline | link unlink | bullist numlist | blockquote",
                      plugins: "link lists",
                      height: 200,
                      branding: false,
                      setup: function (editor) {
                        editor.on("change", function () {
                          editor.save();
                        });
                        editor.on("blur", function () {
                          editor.save();
                        });
                        editor.on("init", function () {
                          editor.setContent(content);
                        });
                      },
                    });
                  }, 150 * (index + 1)); // Stagger initialization to avoid conflicts
                } else {
                  // No TinyMCE editor on this textarea, just update ID
                  var newId = newName
                    .replace(/[\[\]]/g, "_")
                    .replace(/__+/g, "_")
                    .replace(/_$/, "");
                  $field.attr("id", newId);
                }
              }
            } else {
              // Regular field (not textarea), update ID
              var newId = newName
                .replace(/[\[\]]/g, "_")
                .replace(/__+/g, "_")
                .replace(/_$/, "");
              $field.attr("id", newId);
            }
          }
        });
      });
  }

  // Update repeater controls and counters
  function updateRepeaterControls(container) {
    var maxItems = container.data("max");
    var currentCount = container.find(
      ".repeater-item:not(.repeater-template)"
    ).length;
    var addButton = container.find(".add-repeater-item");
    var limitInfo = container.find(".repeater-limit-info");

    // Show/hide add button based on max limit
    if (
      maxItems !== false &&
      maxItems !== "false" &&
      currentCount >= parseInt(maxItems)
    ) {
      addButton.hide();
    } else {
      addButton.show();
    }

    // Update counter display
    if (limitInfo.length) {
      if (maxItems !== false && maxItems !== "false") {
        limitInfo.text("(" + currentCount + "/" + maxItems + " items)");
      } else {
        limitInfo.text("(" + currentCount + " items)");
      }
    }
  }

  // Image upload functionality
  $(document).on(
    "click",
    ".upload-image-button, .select-image-btn",
    function (e) {
      e.preventDefault();
      e.stopImmediatePropagation();

      var button = $(this);

      // Prevent multiple uploads
      if (button.hasClass("uploading") || button.prop("disabled")) {
        return false;
      }

      handleImageUpload(button);
    }
  );

  // Image removal functionality
  $(document).on(
    "click",
    ".remove-image-button, .remove-image-btn",
    function (e) {
      e.preventDefault();
      e.stopImmediatePropagation();

      if (!confirm("Are you sure you want to remove this image?")) {
        return false;
      }

      handleImageRemoval($(this));
    }
  );

  // Handle image upload
  function handleImageUpload(button) {
    var container = button.closest(".image-field");
    var targetInput = container.find('input[type="hidden"]');
    var preview = container.find(".image-preview");
    var removeButton = container.find(
      ".remove-image-button, .remove-image-btn"
    );

    if (typeof wp === "undefined" || typeof wp.media === "undefined") {
      alert(
        "WordPress media library is not available. Please refresh the page."
      );
      return false;
    }

    // Set uploading state
    button.addClass("uploading").prop("disabled", true).text("Loading...");

    var frame = wp.media({
      title: "Select Image",
      button: { text: "Use Image" },
      multiple: false,
      library: { type: "image" },
    });

    frame.on("select", function () {
      try {
        var attachment = frame.state().get("selection").first().toJSON();
        if (attachment && attachment.id) {
          targetInput.val(attachment.id);

          // Get best available image size
          var imageUrl = getImageUrl(attachment);
          if (preview.length && imageUrl) {
            updateImagePreview(preview, imageUrl);
            preview.show();
          }

          button.text("Change Image");
          removeButton.show();
        }
      } catch (error) {
        console.error("Error selecting image:", error);
        alert("Error selecting image. Please try again.");
      } finally {
        button.removeClass("uploading").prop("disabled", false);
      }
    });

    frame.on("close", function () {
      button.removeClass("uploading").prop("disabled", false);
      if (button.text() === "Loading...") {
        button.text("Select Image");
      }
    });

    frame.open();
  }

  // Handle image removal
  function handleImageRemoval(button) {
    var container = button.closest(".image-field");
    var targetInput = container.find('input[type="hidden"]');
    var preview = container.find(".image-preview");
    var selectButton = container.find(
      ".upload-image-button, .select-image-btn"
    );

    targetInput.val("");
    preview.html("").hide();
    button.hide();
    selectButton
      .text("Select Image")
      .removeClass("uploading")
      .prop("disabled", false);
  }

  // Get best available image URL
  function getImageUrl(attachment) {
    if (attachment.sizes) {
      if (attachment.sizes.thumbnail) {
        return attachment.sizes.thumbnail.url;
      } else if (attachment.sizes.medium) {
        return attachment.sizes.medium.url;
      }
    }
    return attachment.url || "";
  }

  // Update image preview
  function updateImagePreview(preview, imageUrl) {
    var img =
      '<img src="' +
      imageUrl +
      '" style="max-width: 150px; height: auto; border: 1px solid #ddd; padding: 2px;" />';
    preview.html(img);
  }

  // Save all TinyMCE editors before form submission
  $("form").on("submit", function () {
    if (typeof tinymce !== "undefined") {
      tinymce.triggerSave();
    }
  });

  // Initialize TinyMCE for existing editors on page load
  $(window).on("load", function () {
    setTimeout(function () {
      // Find all existing textareas in repeater items that should be TinyMCE
      $(".repeater-item:not(.repeater-template)").each(function (index) {
        var $item = $(this);

        $item.find("textarea").each(function () {
          var $textarea = $(this);
          var textareaId = $textarea.attr("id");

          // Check if this should be a TinyMCE editor and isn't initialized yet
          if (
            textareaId &&
            typeof tinymce !== "undefined" &&
            !tinymce.get(textareaId) &&
            $textarea.closest(".repeater-field").length > 0
          ) {
            // Check if parent label suggests this should be an editor
            var parentLabel = $textarea
              .closest(".repeater-field")
              .find("label")
              .text()
              .toLowerCase();

            // Initialize if it's likely a rich text field (answer, description, content, etc.)
            if (
              parentLabel.includes("answer") ||
              parentLabel.includes("description") ||
              parentLabel.includes("content")
            ) {
              setTimeout(function () {
                tinymce.init({
                  selector: "#" + textareaId,
                  menubar: false,
                  statusbar: false,
                  toolbar:
                    "bold italic underline | link unlink | bullist numlist | blockquote",
                  plugins: "link lists",
                  height: 200,
                  branding: false,
                  setup: function (editor) {
                    editor.on("change", function () {
                      editor.save();
                    });
                    editor.on("blur", function () {
                      editor.save();
                    });
                  },
                });
              }, 200 * (index + 1)); // Stagger to avoid conflicts
            }
          }
        });
      });
    }, 500); // Wait for page to fully load
  });
});
