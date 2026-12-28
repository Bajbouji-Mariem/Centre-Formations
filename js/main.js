const deleteBtn = document.getElementById("deleteBtn");
const deleteModal = document.getElementById("deleteModal");
const cancelBtn = document.getElementById("cancelBtn");

deleteBtn.addEventListener("click", () => {
    deleteModal.classList.add("active");
});

cancelBtn.addEventListener("click", () => {
    deleteModal.classList.remove("active");
});