document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("task-form");
    if (!form) {
        return;
    }

    form.addEventListener("submit", (event) => {
        const title = form.querySelector("[name='title']");
        const dueDate = form.querySelector("[name='due_date']");
        const category = form.querySelector("[name='category_id']");

        const errors = [];

        // Client-side validation helps users before the server check.
        if (!title.value || title.value.trim().length < 3) {
            errors.push("Titel moet minimaal 3 tekens bevatten.");
        }

        if (!dueDate.value) {
            errors.push("Vul een deadline in.");
        }

        if (!category.value) {
            errors.push("Kies een categorie.");
        }

        if (errors.length > 0) {
            event.preventDefault();
            alert(errors.join("\n"));
        }
    });
});
