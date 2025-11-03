;(($) => {
  $(document).ready(() => {
    // Tab navigation for settings
    $(".nav-tab").on("click", function (e) {
      e.preventDefault()
      const target = $(this).attr("href")

      $(".nav-tab").removeClass("nav-tab-active")
      $(this).addClass("nav-tab-active")

      $(".tailmed-settings-tab").hide()
      $(target).show()
    })

    // Confirm delete actions
    $('a[onclick*="confirm"]').on("click", function (e) {
      if (
        !confirm(
          $(this)
            .attr("onclick")
            .match(/'([^']+)'/)[1],
        )
      ) {
        e.preventDefault()
        return false
      }
    })

    // Color picker for future use
    if ($.fn.wpColorPicker) {
      $(".color-picker").wpColorPicker()
    }

    // Auto-save draft functionality for forms
    let autoSaveTimer
    $(".tailmed-form input, .tailmed-form textarea, .tailmed-form select").on("change", () => {
      clearTimeout(autoSaveTimer)
      autoSaveTimer = setTimeout(() => {
        console.log("[v0] Form data changed - consider auto-save")
      }, 2000)
    })
  })
})(window.jQuery)
