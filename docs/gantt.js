const taskList = document.querySelector("[data-task-list]");
const overall = document.querySelector("[data-overall]");
const storageKey = "lightlab-gantt";

let tasks;
try {
  tasks = JSON.parse(localStorage.getItem(storageKey)) || window.lightLabTasks;
} catch {
  tasks = window.lightLabTasks;
}

function renderGantt() {
  taskList.innerHTML = tasks
    .map(
      (task, index) => `
        <article class="gantt-task">
          <div>
            <strong>${task.name}</strong>
            <span>Week ${task.week}</span>
          </div>
          <div class="progress-track">
            <i style="width: ${task.progress}%"></i>
          </div>
          <label>
            <span>${task.progress}%</span>
            <input type="range" min="0" max="100" step="10"
              value="${task.progress}" data-task="${index}">
          </label>
        </article>
      `,
    )
    .join("");

  const total = Math.round(
    tasks.reduce((sum, task) => sum + task.progress, 0) / tasks.length,
  );
  overall.textContent = `${total}% complete`;
  localStorage.setItem(storageKey, JSON.stringify(tasks));
}

taskList.addEventListener("input", (event) => {
  const index = Number(event.target.dataset.task);
  if (Number.isNaN(index)) return;
  tasks[index].progress = Number(event.target.value);
  renderGantt();
});

document.querySelector("[data-reset]").addEventListener("click", () => {
  tasks = structuredClone(window.lightLabTasks);
  renderGantt();
});

renderGantt();
