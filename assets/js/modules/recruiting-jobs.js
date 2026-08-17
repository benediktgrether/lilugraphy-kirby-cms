export function initRecruitingJobs(jobsData) {
  if (!Array.isArray(jobsData)) {
    return;
  }

  const jobList = document.getElementById("jobList");
  const locationFilter = document.getElementById("locationFilter");
  const departmentFilter = document.getElementById("departmentFilter");
  const typeFilter = document.getElementById("typeFilter");

  const detailTitle = document.getElementById("detailTitle");
  const detailLocation = document.getElementById("detailLocation");
  const detailDepartment = document.getElementById("detailDepartment");
  const detailBadge = document.getElementById("detailBadge");
  const detailBenefits = document.getElementById("detailBenefits");
  const detailTasks = document.getElementById("detailTasks");

  const jobDetailsPanel = document.getElementById("jobDetailsPanel");
  const jobIdInput = document.getElementById("job_id");
  const jobTitleInput = document.getElementById("job_title");
  const applyForm = document.querySelector("#apply form");

  if (!jobList) return;

  if (!jobsData.length) {
    if (jobDetailsPanel) {
      jobDetailsPanel.classList.add("hidden");
    }

    jobList.innerHTML = `
      <div class="p-6 text-center">
        Keine Jobs vorhanden
      </div>
    `;
    return;
  }

  let activeJobId = jobsData[0].id;

  function renderBadge(text, isActive) {
    return `
      <span class="rounded-full ${
        isActive
          ? "bg-white/10 text-white border border-white/10"
          : "bg-slate-100 text-slate-700"
      } px-3 py-1 text-sm">
        ${text}
      </span>
    `;
  }

  function renderJobDetails(jobId) {
    const job = jobsData.find((item) => item.id === jobId);
    if (!job) return;

    if (jobIdInput) jobIdInput.value = job.id;
    if (jobTitleInput) jobTitleInput.value = job.title;

    detailTitle.textContent = job.title;
    detailLocation.textContent = job.location;
    detailDepartment.textContent = job.department;
    detailBadge.textContent = job.type;

    detailBenefits.innerHTML = job.benefits
      .map(
        (item) => `
        <li class="flex gap-3">
          <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-slate-900"></span>
          <span>${item}</span>
        </li>
      `,
      )
      .join("");

    detailTasks.innerHTML = job.tasks
      .map(
        (item) => `
        <li class="flex gap-3">
          <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-slate-900"></span>
          <span>${item}</span>
        </li>
      `,
      )
      .join("");
  }

  function renderJobList() {
    const locationValue = locationFilter?.value || "all";
    const departmentValue = departmentFilter?.value || "all";
    const typeValue = typeFilter?.value || "all";

    const filteredJobs = jobsData.filter((job) => {
      const matchesLocation =
        locationValue === "all" || job.location === locationValue;
      const matchesDepartment =
        departmentValue === "all" || job.department === departmentValue;
      const matchesType = typeValue === "all" || job.type === typeValue;

      return matchesLocation && matchesDepartment && matchesType;
    });

    if (
      !filteredJobs.find((job) => job.id === activeJobId) &&
      filteredJobs.length
    ) {
      activeJobId = filteredJobs[0].id;
    }

    if (filteredJobs.length === 0) {
      if (jobDetailsPanel) {
        jobDetailsPanel.classList.add("hidden");
      }

      jobList.innerHTML = `
        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
          <p class="text-lg font-semibold">
            Keine Stellen gefunden
          </p>
        </div>
      `;
      return;
    }

    if (jobDetailsPanel) {
      jobDetailsPanel.classList.remove("hidden");
    }

    jobList.innerHTML = filteredJobs
      .map((job) => {
        const isActive = job.id === activeJobId;

        return `
          <button
            type="button"
            data-job-id="${job.id}"
            class="job-card w-full rounded-[1.5rem] border p-5 text-left transition ${
              isActive
                ? "border-slate-900 bg-slate-900 text-white shadow-lg"
                : "border-slate-200 bg-white hover:border-slate-400 hover:shadow-sm"
            }"
          >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
              <div>
                <h3 class="text-xl font-semibold">
                  ${job.title}
                </h3>

                <div class="mt-3 flex flex-wrap gap-2">
                  ${renderBadge(job.location, isActive)}
                  ${renderBadge(job.department, isActive)}
                  ${renderBadge(job.type, isActive)}
                </div>
              </div>

              <span
                class="rounded-xl ${
                  isActive
                    ? "bg-white text-slate-900"
                    : "bg-slate-900 text-white"
                } px-4 py-2 text-sm font-semibold"
              >
                Details ansehen
              </span>
            </div>
          </button>
        `;
      })
      .join("");

    renderJobDetails(activeJobId);
  }

  jobList.addEventListener("click", (event) => {
    const card = event.target.closest(".job-card");
    if (!card) return;

    activeJobId = card.dataset.jobId;
    renderJobList();
  });

  [locationFilter, departmentFilter, typeFilter].forEach((filter) => {
    filter?.addEventListener("change", renderJobList);
  });

  applyForm?.addEventListener("submit", () => {
    if (!jobIdInput || !jobTitleInput) return;
    if (jobIdInput.value && jobTitleInput.value) return;

    const selectedJob =
      jobsData.find((job) => job.id === activeJobId) || jobsData[0];
    if (!selectedJob) return;

    jobIdInput.value = selectedJob.id;
    jobTitleInput.value = selectedJob.title;
  });

  renderJobList();
}
