 <!-- Javascript Files
    ================================================== -->
 <script src="<?php echo e(asset('frontend/js/plugins.js')); ?>"></script>
 <script src="<?php echo e(asset('frontend/js/designesia.js')); ?>"></script>
 <script src="<?php echo e(asset('frontend/js/validation-booking.js')); ?>"></script>
 <script src="<?php echo e(asset('frontend/js/swiper.js')); ?>"></script>
 <script src="<?php echo e(asset('frontend/js/custom-marquee.js')); ?>"></script>
 <script src="<?php echo e(asset('frontend/js/custom-swiper-1.js')); ?>"></script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script>
     const slider = document.querySelector(".cuisine_slider");

     slider.addEventListener("wheel", (event) => {
         event.preventDefault();
         slider.scrollBy({
             left: event.deltaY * 1.2, // Adjust speed
             behavior: "smooth", // Enables smooth scrolling
         });
     });
     const card_slider = document.querySelector(".more_slider");

     card_slider.addEventListener("wheel", (event) => {
         event.preventDefault();
         card_slider.scrollBy({
             left: event.deltaY * 1.2, // Adjust speed
             behavior: "smooth", // Enables smooth scrolling
         });
     });
     const spotContainer = document.querySelector(".spot-container");

     spotContainer.addEventListener("wheel", (event) => {
         event.preventDefault();
         spotContainer.scrollBy({
             left: event.deltaY * 1.2, // Adjust speed
             behavior: "smooth", // Enables smooth scrolling
         });
     });
     const featureContainer = document.querySelector(".feature-container");

     featureContainer.addEventListener("wheel", (event) => {
         event.preventDefault();
         featureContainer.scrollBy({
             left: event.deltaY * 1.2, // Adjust speed
             behavior: "smooth", // Enables smooth scrolling
         });
     });
     const budgetContainer = document.querySelector(".budget-container");

     budgetContainer.addEventListener("wheel", (event) => {
         event.preventDefault();
         budgetContainer.scrollBy({
             left: event.deltaY * 1.2, // Adjust speed
             behavior: "smooth", // Enables smooth scrolling
         });
     });

 </script>
 <script>
     function formatUKMobileNumber(phoneNumber) {
         // Remove all non-numeric characters
         phoneNumber = phoneNumber.replace(/\D/g, '');

         // Limit the number of digits to 11 (UK mobile numbers are 11 digits)
         if (phoneNumber.length > 11) {
             phoneNumber = phoneNumber.slice(0, 11); // Slice to 11 digits
         }

         // Check if the phone number has 11 digits and starts with '07' (Mobile number)
         if (phoneNumber.length === 11 && phoneNumber.startsWith('07')) {
             // Format as 07xxx xxxxxx
             return phoneNumber.replace(/^(\d{5})(\d{6})$/, '$1 $2');
         }

         return phoneNumber; // Return the formatted number without error message yet
     }

     function updatePhoneNumber() {
         const phoneInput = document.getElementById('phone_no');
         const rawInput = phoneInput.value;

         // Format the phone number as the user types, with a limit of 11 digits
         const formattedNumber = formatUKMobileNumber(rawInput);

         // Update the input field with the formatted number
         phoneInput.value = formattedNumber;

         // Validation: only when the user has typed 11 digits
         if (formattedNumber.length === 11 && formattedNumber.startsWith('07')) {
             phoneInput.setCustomValidity(''); // Clear any previous custom validity message
         }
     }

 </script>
 <script>
     const hiddenInput = document.getElementById('hiddenDate');

     flatpickr("#customDate", {
         dateFormat: "d M"
         , defaultDate: "today",
         onChange: updateHiddenDate
         , onReady: updateHiddenDate
        });

     function updateHiddenDate(selectedDates) {
         if (selectedDates.length > 0) {
             const date = selectedDates[0];
             const yyyy = date.getFullYear();
             const mm = String(date.getMonth() + 1).padStart(2, '0');
             const dd = String(date.getDate()).padStart(2, '0');
             hiddenInput.value = `${yyyy}-${mm}-${dd}`;
         }
     }

 </script>
<?php /**PATH C:\xampp\htdocs\reservationdinesX\resources\views/frontend/body/scripts.blade.php ENDPATH**/ ?>