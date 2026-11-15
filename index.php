<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="Simona" />
    <title>To-Do App</title>
    <link rel="stylesheet" href="styles/index.css">
</head>
<body>
    <header>To-Do App</header>

    <div class="main-container">
        <div class="container">
            <h2>Create New Task</h2>

            <form id="taskForm">
                <input type="text" id="title" placeholder="Task title" required>
                <textarea id="text" placeholder="Task description" required></textarea>
                <input type="date" id="date" required>

                <div class="buttons">
                    <button type="submit"><b>Save</b></button>
                    <button type="reset"><b>Clear</b></button>
                </div>
            </form>
        </div>

        <div class="tasks-container">
            <h2>My Tasks</h2>
            <div id="taskList"></div>
        </div>
    </div>

    <script>
        const taskForm = document.getElementById("taskForm");
        const taskList = document.getElementById("taskList");

        taskForm.addEventListener("submit", function(e) {
            e.preventDefault();

            const title = document.getElementById("title").value;
            const text = document.getElementById("text").value;
            const date = document.getElementById("date").value;
            const task = document.createElement("div");
            task.classList.add("task-card");

            task.innerHTML = `
                <h3>${escapeHTML(title)}</h3>
                <p>${escapeHTML(text)}</p>
                <small>Created at: ${escapeHTML(date)}</small>

                <div class="task-actions">
                    <button type="button" class="complete-btn">Complete</button>
                    <button type="button" class="delete-btn">Delete</button>
                </div>
            `;

            const completeButton = task.querySelector(".complete-btn");

            completeButton.addEventListener("click", function() {
                task.classList.toggle("completed");

                if (task.classList.contains("completed")) {
                    completeButton.textContent = "Undo";
                } else {
                    completeButton.textContent = "Complete";
                }
            });

            const deleteButton = task.querySelector(".delete-btn");

            deleteButton.addEventListener("click", function() {
                task.remove();
            });

            taskList.appendChild(task);
            taskForm.reset();
        });

        function escapeHTML(value) {
            return value.replace(/[&<>"']/g, function(char) {
                return {
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;"
                }[char];
            });
        }
    </script>
</body>
</html>