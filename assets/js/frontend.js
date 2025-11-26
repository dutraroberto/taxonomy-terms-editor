/**
 * Taxonomy Terms Editor - Frontend JavaScript
 */
(function ($) {
  "use strict";

  const TTE_Frontend = {
    init: function () {
      this.bindEvents();
    },

    bindEvents: function () {
      // Edit button click
      $(document).on("click", ".tte-btn-edit", this.startEdit.bind(this));

      // Cancel button click
      $(document).on("click", ".tte-btn-cancel", this.cancelEdit.bind(this));

      // Save button click
      $(document).on("click", ".tte-btn-save", this.saveEdit.bind(this));

      // Delete button click
      $(document).on("click", ".tte-btn-delete", this.deleteTerm.bind(this));

      // Enter key to save
      $(document).on("keypress", ".tte-term-input", function (e) {
        if (e.which === 13) {
          e.preventDefault();
          $(this)
            .closest(".tte-term-item")
            .find(".tte-btn-save")
            .trigger("click");
        }
      });

      // Escape key to cancel
      $(document).on("keyup", ".tte-term-input", function (e) {
        if (e.which === 27) {
          $(this)
            .closest(".tte-term-item")
            .find(".tte-btn-cancel")
            .trigger("click");
        }
      });
    },

    startEdit: function (e) {
      e.preventDefault();
      const $item = $(e.currentTarget).closest(".tte-term-item");

      // Close any other open edit forms
      $(".tte-term-item.tte-editing").each(function () {
        if (!$(this).is($item)) {
          TTE_Frontend.cancelEdit({
            currentTarget: $(this).find(".tte-btn-cancel")[0],
          });
        }
      });

      $item.addClass("tte-editing");
      $item.find(".tte-term-content").hide();
      $item.find(".tte-term-edit-form").show();
      $item.find(".tte-term-input").focus().select();
    },

    cancelEdit: function (e) {
      e.preventDefault && e.preventDefault();
      const $item = $(e.currentTarget).closest(".tte-term-item");

      // Reset input value to original
      const originalName = $item.find(".tte-term-name").text();
      $item.find(".tte-term-input").val(originalName);

      $item.removeClass("tte-editing");
      $item.find(".tte-term-edit-form").hide();
      $item.find(".tte-term-content").show();
    },

    saveEdit: function (e) {
      e.preventDefault();
      const $item = $(e.currentTarget).closest(".tte-term-item");
      const $editor = $item.closest(".tte-terms-editor");
      const $input = $item.find(".tte-term-input");
      const $saveBtn = $item.find(".tte-btn-save");

      const termId = $item.data("term-id");
      const newName = $input.val().trim();
      const taxonomy = $editor.data("taxonomy");
      const originalName = $item.find(".tte-term-name").text();

      // Validate
      if (!newName) {
        $input.focus();
        return;
      }

      // No change
      if (newName === originalName) {
        this.cancelEdit(e);
        return;
      }

      // Add loading state
      $item.addClass("tte-saving");
      $saveBtn.addClass("tte-loading");

      $.ajax({
        url: tteFrontend.ajaxurl,
        type: "POST",
        data: {
          action: "tte_update_term",
          nonce: tteFrontend.nonce,
          term_id: termId,
          new_name: newName,
          taxonomy: taxonomy,
        },
        success: function (response) {
          $item.removeClass("tte-saving");
          $saveBtn.removeClass("tte-loading");

          if (response.success) {
            // Update the term name
            $item.find(".tte-term-name").text(newName);
            $item.find(".tte-term-input").val(newName);

            // Close edit form
            $item.removeClass("tte-editing");
            $item.find(".tte-term-edit-form").hide();
            $item.find(".tte-term-content").show();

            // Show success indicator
            $item.addClass("tte-saved");
            setTimeout(function () {
              $item.removeClass("tte-saved");
            }, 1500);
          } else {
            alert(response.data.message || tteFrontend.strings.error);
          }
        },
        error: function () {
          $item.removeClass("tte-saving");
          $saveBtn.removeClass("tte-loading");
          alert(tteFrontend.strings.error);
        },
      });
    },

    deleteTerm: function (e) {
      e.preventDefault();

      if (!confirm(tteFrontend.strings.confirmDelete)) {
        return;
      }

      const $item = $(e.currentTarget).closest(".tte-term-item");
      const $editor = $item.closest(".tte-terms-editor");
      const $deleteBtn = $item.find(".tte-btn-delete");

      const termId = $item.data("term-id");
      const taxonomy = $editor.data("taxonomy");

      // Add loading state
      $item.addClass("tte-deleting");
      $deleteBtn.addClass("tte-loading");

      $.ajax({
        url: tteFrontend.ajaxurl,
        type: "POST",
        data: {
          action: "tte_delete_term",
          nonce: tteFrontend.nonce,
          term_id: termId,
          taxonomy: taxonomy,
        },
        success: function (response) {
          if (response.success) {
            // Remove the item with animation
            $item.addClass("tte-removing");
            setTimeout(function () {
              $item.remove();
            }, 300);
          } else {
            $item.removeClass("tte-deleting");
            $deleteBtn.removeClass("tte-loading");
            alert(response.data.message || tteFrontend.strings.deleteError);
          }
        },
        error: function () {
          $item.removeClass("tte-deleting");
          $deleteBtn.removeClass("tte-loading");
          alert(tteFrontend.strings.deleteError);
        },
      });
    },
  };

  $(document).ready(function () {
    TTE_Frontend.init();
  });
})(jQuery);
