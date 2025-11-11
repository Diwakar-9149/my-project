document.addEventListener("DOMContentLoaded", function () {
  const reviewForm = document.getElementById("reviewForm");
  const reviewsContainer = document.querySelector(".review-cards");

  reviewForm.addEventListener("submit", function (event) {
    event.preventDefault(); // Prevent form reload

    // Get values from form
    const userName = document.getElementById("userName").value.trim();
    const userReview = document.getElementById("userReview").value.trim();

    // Check if both fields are filled
    if (userName !== "" && userReview !== "") {
      // Create a new card div
      const newCard = document.createElement("div");
      newCard.classList.add("card");

      // Add inner content
      newCard.innerHTML = `
        <p>"${userReview}"</p>
        <span>- ${userName}</span>
      `;

      // Add card to the top or bottom of reviews container
      reviewsContainer.appendChild(newCard);

      // Reset form
      reviewForm.reset();

      // Optional: show success alert
      alert("Thank you for your review!");
    } else {
      alert("Please fill out both fields before submitting.");
    }
  });
});