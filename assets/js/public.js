;(($) => {
  let currentStep = 1
  let selectedPlan = null
  let basePrice = 0
  let discountAmount = 0
  let discountCode = ""
  const tailmedData = window.tailmedData // Declare tailmedData variable
  const jQuery = window.jQuery // Declare jQuery variable

  $(document).ready(() => {
    initBookingForm()
  })

  function initBookingForm() {
    // Select fee plan
    $(".tailmed-select-plan").on("click", function () {
      const $plan = $(this).closest(".tailmed-fee-plan")
      selectedPlan = $plan.data("plan-id")
      basePrice = Number.parseFloat($plan.data("plan-price"))

      // Highlight selected plan
      $(".tailmed-fee-plan").removeClass("selected")
      $plan.addClass("selected")

      // Move to next step
      goToStep(2)
    })

    // Next step button
    $(".tailmed-next-step").on("click", function () {
      const $form = $(this).closest("form")

      if ($form[0].checkValidity()) {
        goToStep(currentStep + 1)
      } else {
        $form[0].reportValidity()
      }
    })

    // Previous step button
    $(".tailmed-prev-step").on("click", () => {
      goToStep(currentStep - 1)
    })

    // Apply discount
    $("#tailmed-apply-discount").on("click", () => {
      const code = $("#discount_code").val().trim()

      if (!code) {
        showDiscountMessage("Please enter a discount code.", "error")
        return
      }

      applyDiscount(code)
    })

    // Update price when moving to payment step
    $(document).on("stepChanged", (e, step) => {
      if (step === 3) {
        updatePriceSummary()
      }
    })

    // Submit booking
    $("#tailmed-payment-form").on("submit", (e) => {
      e.preventDefault()
      submitBooking()
    })

    // Set minimum date for consultation
    const today = new Date().toISOString().split("T")[0]
    $("#consultation_date").attr("min", today)
  }

  function goToStep(step) {
    if (step < 1 || step > 4) return

    // Hide all steps
    $(".tailmed-step").removeClass("tailmed-step-active")

    // Show target step
    $(`.tailmed-step[data-step="${step}"]`).addClass("tailmed-step-active")

    // Update progress
    $(".tailmed-progress-step").removeClass("tailmed-progress-active")
    $(`.tailmed-progress-step[data-step="${step}"]`).addClass("tailmed-progress-active")

    currentStep = step

    // Scroll to top
    $("html, body").animate(
      {
        scrollTop: $("#tailmed-booking-form").offset().top - 100,
      },
      300,
    )

    // Trigger event
    $(document).trigger("stepChanged", [step])
  }

  function updatePriceSummary() {
    const currency = tailmedData.currencySymbol

    $("#tailmed-base-price").text(currency + basePrice.toFixed(2))

    if (discountAmount > 0) {
      $(".tailmed-discount-row").show()
      $("#tailmed-discount-amount").text("-" + currency + discountAmount.toFixed(2))
    } else {
      $(".tailmed-discount-row").hide()
    }

    const finalPrice = basePrice - discountAmount
    $("#tailmed-total-price").text(currency + finalPrice.toFixed(2))
  }

  function applyDiscount(code) {
    $.ajax({
      url: tailmedData.ajaxUrl,
      type: "POST",
      data: {
        action: "tailmed_validate_discount",
        nonce: tailmedData.nonce,
        code: code,
        amount: basePrice,
      },
      success: (response) => {
        if (response.success) {
          discountAmount = response.data.discount_amount
          discountCode = code
          updatePriceSummary()
          showDiscountMessage(response.data.message, "success")
        } else {
          discountAmount = 0
          discountCode = ""
          updatePriceSummary()
          showDiscountMessage(response.data.message, "error")
        }
      },
      error: () => {
        showDiscountMessage("Failed to validate discount code.", "error")
      },
    })
  }

  function showDiscountMessage(message, type) {
    const $msg = $("#tailmed-discount-message")
    $msg.text(message).removeClass("success error").addClass(type)
  }

  function submitBooking() {
    const $btn = $("#tailmed-submit-booking")
    $btn.prop("disabled", true).text("Processing...")

    // Combine date and time
    const date = $("#consultation_date").val()
    const time = $("#consultation_time").val()
    const datetime = date + " " + time + ":00"

    const bookingData = {
      action: "tailmed_create_booking",
      nonce: tailmedData.nonce,
      fee_plan_id: selectedPlan,
      referring_doctor_id: $("#referring_doctor_id").val(),
      client_name: $("#client_name").val(),
      client_email: $("#client_email").val(),
      client_phone: $("#client_phone").val(),
      pet_name: $("#pet_name").val(),
      pet_species: $("#pet_species").val(),
      pet_breed: $("#pet_breed").val(),
      pet_age: $("#pet_age").val(),
      consultation_reason: $("#consultation_reason").val(),
      scheduled_datetime: datetime,
      total_amount: basePrice,
      discount_code: discountCode,
      discount_amount: discountAmount,
      final_amount: basePrice - discountAmount,
      payment_method: $('input[name="payment_method"]:checked').val(),
    }

    $.ajax({
      url: tailmedData.ajaxUrl,
      type: "POST",
      data: bookingData,
      success: (response) => {
        if (response.success) {
          // Show booking details
          const details = `
            <p><strong>Booking Reference:</strong> ${response.data.booking_reference}</p>
            <p><strong>Pet:</strong> ${bookingData.pet_name}</p>
            <p><strong>Date:</strong> ${date} at ${time}</p>
            <p><strong>Total:</strong> ${tailmedData.currencySymbol}${bookingData.final_amount.toFixed(2)}</p>
          `
          $("#tailmed-booking-details").html(details)

          // Go to confirmation
          goToStep(4)
        } else {
          alert(response.data.message)
          $btn.prop("disabled", false).text("Complete Booking")
        }
      },
      error: () => {
        alert("An error occurred. Please try again.")
        $btn.prop("disabled", false).text("Complete Booking")
      },
    })
  }
})(window.jQuery) // Use window.jQuery instead of jQuery
