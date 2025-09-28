document.addEventListener("DOMContentLoaded", function () {
    const tabButtons = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

   
    const fetchData = (url, elementId) => {
        fetch(url)
            .then(response => response.json())
            .then(data => {
                let html = "";

                if (elementId === "studentTable") {
    data.forEach(row => {
        html += `
            <tr>
                <td>${row.stud_id}</td>
                <td>${row.name}</td>
                <td>${row.program_name}</td>
                <td>${row.allowance}</td>
                <td>
                    <button onclick="editStudent(${row.stud_id}, '${row.name}', ${row.allowance}, '${row.year_level}', ${row.program_id})">Edit</button>
                    <button onclick="deleteStudent(${row.stud_id})">Delete</button>
                </td>
            </tr>
        `;
    });
} else if (elementId === "programTable") {
    data.forEach(row => {
        html += `
            <tr>
                <td>${row.program_id}</td>
                <td>${row.program_name}</td>
                <td>${row.ins_name}</td>
                <td>
                    <button onclick="editProgram('${row.program_id}', '${row.program_name}', '${row.ins_name}')">Edit</button>
                    <button onclick="deleteProgram('${row.program_id}')">Delete</button>
                </td>
            </tr>
        `;
    });
}

                 else if (elementId === "yearSemTable") {
    data.forEach(row => {
        html += `
            <tr>
                <td>${row.sem_id}</td>
                <td>${row.year_from} - ${row.year_to}</td>
                <td>${row.sem_name}</td>
                <td>
                    <button onclick="editYearSem(${row.sem_id}, '${row.year_from}', '${row.year_to}', '${row.sem_name}')">Edit</button>
<button onclick="deleteYearSem(${row.sem_id})">Delete</button>


                </td>
            </tr>
        `;
    });


                } else if (elementId === "subjectTable") {
    data.forEach(row => {
        html += `
            <tr>
                <td>${row.subject_id}</td>
                <td>${row.sub_code}</td>
                <td>${row.subject_name}</td>
                <td>${row.units}</td>
                <td>${row.schedule}</td>
                <td>${row.sem_name}</td>
                <td>
                    <button onclick="editSubject(${row.subject_id}, '${row.sub_code}', '${row.subject_name}', ${row.units}, '${row.schedule}', ${row.sem_id})">Edit</button>
                    <button onclick="deleteSubject(${row.subject_id})">Delete</button>
                </td>
            </tr>
        `;
    });
}

                 else if (elementId === "enrolledTable") {
    data.forEach(row => {
        html += `
            <tr>
                <td>${row.stud_id}</td>
                <td>${row.student_name}</td>
                <td>${row.subject_id ?? "-"}</td>
                <td>${row.subject_name ?? "Not Enrolled"}</td>
                <td>${row.sub_code ?? "-"}</td>
                <td>
                    <button onclick="editEnrollment(
                        ${row.enroll_id},
                        ${row.stud_id},
                        '${row.student_name}',
                        '${row.year_level}',
                        ${row.program_id},
                        '${row.section}',
                        ${row.subject_id},
                        '${row.sub_code}',
                        '${row.subject_name}',
                        ${row.units},
                        '${row.schedule}'
                    )">Edit</button>
                    <button onclick="deleteEnrollment(${row.enroll_id})">Delete</button>
                </td>
            </tr>
        `;
    });
}



                document.getElementById(elementId).innerHTML = html;
            })
            .catch(error => console.error("Error loading data:", error));
    };
    window.fetchData = fetchData;
   
    const showSection = (sectionId) => {
        tabContents.forEach(section => section.classList.add("hidden"));
        document.getElementById(sectionId).classList.remove("hidden");

        tabButtons.forEach(btn => btn.classList.remove("active"));
        document.querySelector(`[data-section="${sectionId}"]`).classList.add("active");
    };

    tabButtons.forEach(button => {
        button.addEventListener("click", () => {
            const sectionId = button.dataset.section;
            showSection(sectionId);

            if (sectionId === "students-section") {
                fetchData("student.php", "studentTable");
            } else if (sectionId === "programs-section") {
                fetchData("program.php", "programTable");
            } else if (sectionId === "yearsem-section") {
                fetchData("yearSem.php", "yearSemTable");
            } else if (sectionId === "subject-section") {
                fetchData("subject.php", "subjectTable");
            } else if (sectionId === "enrollments-section") {
                fetchData("enrolled.php", "enrolledTable");
            }
        });
    });

    
    fetchData("student.php", "studentTable");

    
    function showEnrollForm() {
        document.getElementById("enrollForm").style.display = "block";
        document.getElementById("enrollmentContainer").classList.add("blurred");
    }

    function hideEnrollForm() {
        document.getElementById("enrollForm").style.display = "none";
        document.getElementById("enrollmentContainer").classList.remove("blurred");
    }

    window.showEnrollForm = showEnrollForm;
    window.hideEnrollForm = hideEnrollForm;

    document.querySelector("#enrollForm .close-button")?.addEventListener("click", hideEnrollForm);
    document.querySelector("#enrollForm .close-form")?.addEventListener("click", hideEnrollForm);

    
    function showAddStudentForm() {
        document.getElementById("addStudentContainer").style.display = "block";
        document.getElementById("studentTable").classList.add("blurred");
    }

    function hideAddStudentForm() {
        document.getElementById("addStudentContainer").style.display = "none";
        document.getElementById("studentTable").classList.remove("blurred");
    }

    window.showAddStudentForm = showAddStudentForm;
    window.hideAddStudentForm = hideAddStudentForm;

    const closeFormBtn = document.getElementById("closeFormBtn");
    const cancelFormBtn = document.getElementById("cancelFormBtn");

    closeFormBtn?.addEventListener("click", hideAddStudentForm);
    cancelFormBtn?.addEventListener("click", hideAddStudentForm);

    
    document.getElementById("addStudentForm")?.addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const studentData = Object.fromEntries(formData.entries());

    let url = this.dataset.mode === "edit" ? "editstudent.php" : "addstudent.php";

    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(studentData)
    })
    .then(async response => {
        const text = await response.text();
        if (!response.ok) throw new Error("HTTP error " + response.status + ": " + text);
        return JSON.parse(text);
    })
    .then(data => {
        if (data.status === "success") {
            hideAddStudentForm();
            this.reset();
            this.dataset.mode = "add"; 
            document.querySelector(".form-title").textContent = "Add Student";
            document.querySelector(".form-subtitle").textContent = "Fill out this form to add a student.";

            fetchData("student.php", "studentTable");
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(error => {
        console.error("Error adding/editing student:", error);
        alert("An error occurred. Check console for details.");
    });
});


    fetch("get_programs.php?type=programs")
        .then(res => res.json())
        .then(programs => {
            const programSelect = document.getElementById("programSelect");
            const enrollProgramSelect = document.getElementById("enrollProgramSelect");

            programs.forEach(p => {
                const option1 = document.createElement("option");
                option1.value = p.program_id;
                option1.textContent = p.program_name;
                programSelect?.appendChild(option1);

                const option2 = document.createElement("option");
                option2.value = p.program_id;
                option2.textContent = p.program_name;
                enrollProgramSelect?.appendChild(option2);
            });
        })
        .catch(err => console.error("Failed to load programs:", err));

   
    const subjectSelect = document.getElementById("subjectSelect");
    if (subjectSelect) {
        const subjectCodeInput = document.getElementById("subjectCode");
        const subjectTitleInput = document.getElementById("subjectTitle");
        const unitsInput = document.getElementById("units");
        const scheduleInput = document.getElementById("schedule");

        fetch("get_subjects.php?type=subjects")
            .then(res => res.json())
            .then(subjects => {
                const subjectMap = {};x 
                subjects.forEach(sub => {
                    subjectMap[sub.subject_id] = sub;
                    const option = document.createElement("option");
                    option.value = sub.subject_id;
                    option.textContent = `${sub.sub_code} - ${sub.subject_name}`;
                    subjectSelect.appendChild(option);
                });

                subjectSelect.addEventListener("change", function () {
                    const selected = subjectMap[this.value];
                    if (selected) {
                        subjectCodeInput.value = selected.sub_code;
                        subjectTitleInput.value = selected.subject_name;
                        unitsInput.value = selected.units;
                        scheduleInput.value = selected.schedule;
                    } else {
                        subjectCodeInput.value = "";
                        subjectTitleInput.value = "";
                        unitsInput.value = "";
                        scheduleInput.value = "";
                    }
                });
            })
            .catch(err => console.error("Failed to load subjects:", err));
    }

  
    document.getElementById("enrollmentForm")?.addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const enrollmentData = Object.fromEntries(formData.entries());

    
    if (this.dataset.mode === "edit") {
        enrollmentData.enroll_id = this.dataset.enroll_id;
    }

    const url = this.dataset.mode === "edit" ? "editenrollment.php" : "addenrollment.php";

    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(enrollmentData)
    })
    .then(async response => {
        const text = await response.text();
        if (!response.ok) throw new Error("HTTP error " + response.status + ": " + text);
        return JSON.parse(text);
    })
    .then(data => {
        if (data.status === "success") {
            hideEnrollForm();
            this.reset();
            this.dataset.mode = "add";
            document.querySelector("#enrollForm .form-title").textContent = "Subject Enrollment Form";
            document.querySelector("#enrollForm .form-subtitle").textContent = "Fill out this form to enroll in a subject.";

            window.fetchData("enrolled.php", "enrolledTable");
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(error => {
        console.error("Fetch/JSON Error:", error);
        alert("An error occurred. Please check the console for details.");
    });
});

   
    document.getElementById("closeEnrollMessage")?.addEventListener("click", () => {
        document.getElementById("enrollConfirmationMessage").style.display = "none";
    });
});


window.editStudent = function (id, name, allowance, year_level, program_id) {
    showAddStudentForm();

    
    const form = document.getElementById("addStudentForm");
    form.stud_id.value = id;
    form.name.value = name;
    form.allowance.value = allowance;
    form.year_level.value = year_level;
    form.program_id.value = program_id;

    
    document.querySelector(".form-title").textContent = "Edit Student";
    document.querySelector(".form-subtitle").textContent = "Update this student's information.";
    form.dataset.mode = "edit"; 
};


window.deleteStudent = function (id) {
    if (confirm("Are you sure you want to delete this student?")) {
        console.log("Deleting student:", id);
        fetch("deletestudent.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ stud_id: id })
        })
        .then(res => res.json())
        .then(data => {
            console.log("Server response:", data);
            if (data.status === "success") {
                window.fetchData("student.php", "studentTable"); 
            } else {
                alert("Error deleting: " + data.message);
            }
        })
        .catch(err => console.error("Delete error:", err));
    }
};

window.deleteEnrollment = function (id) {
    if (confirm("Are you sure you want to delete this enrollment?")) {
        console.log("Deleting enrollment:", id); 
        fetch("deleteenrollment.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ enroll_id: id })
        })
        .then(async res => {
            const text = await res.text();
            console.log("Raw delete response:", text); 
            return JSON.parse(text);
        })
        .then(data => {
            if (data.status === "success") {
                window.fetchData("enrolled.php", "enrolledTable");
            } else {
                alert("Error deleting: " + data.message);
            }
        })
        .catch(err => console.error("Delete enrollment error:", err));
    }
};

document.getElementById("enrollmentForm")?.addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const enrollmentData = Object.fromEntries(formData.entries());

    if (this.dataset.mode === "edit") {
        enrollmentData.enroll_id = this.dataset.enroll_id;
    }

    console.log("Submitting enrollment:", enrollmentData); 

    const url = this.dataset.mode === "edit" ? "editenrollment.php" : "addenrollment.php";
    
    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(enrollmentData)
    })
    .then(async response => {
        const text = await response.text();
        console.log("Raw edit/add response:", text); 
        return JSON.parse(text);
    })
    .then(data => {
        if (data.status === "success") {
            hideEnrollForm();
            this.reset();
            this.dataset.mode = "add";
            document.querySelector("#enrollForm .form-title").textContent = "Subject Enrollment Form";
            document.querySelector("#enrollForm .form-subtitle").textContent = "Fill out this form to enroll in a subject.";
            window.fetchData("enrolled.php", "enrolledTable");
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(error => console.error("Fetch/JSON Error:", error));
});


window.editEnrollment = function (enroll_id, stud_id, student_name, year_level, program_id, section, subject_id, sub_code, subject_name, units, schedule) {
    showEnrollForm();

    const form = document.getElementById("enrollmentForm");

  
    form.student_id.value = stud_id;
    form.student_name.value = student_name;
    form.year_level.value = year_level;
    form.program_id.value = program_id;
    form.section.value = section;

    form.subject_id.value = subject_id;
    document.getElementById("subjectCode").value = sub_code;
    document.getElementById("subjectTitle").value = subject_name;
    document.getElementById("units").value = units;
    document.getElementById("schedule").value = schedule;

   
    form.dataset.mode = "edit";
    form.dataset.enroll_id = enroll_id;

    
    document.querySelector("#enrollForm .form-title").textContent = "Edit Enrollment";
    document.querySelector("#enrollForm .form-subtitle").textContent = "Update this enrollment.";
};


function showAddProgramForm() {
    document.getElementById("addProgramContainer").style.display = "block";
    document.getElementById("programTable").classList.add("blurred");
}
function hideAddProgramForm() {
    document.getElementById("addProgramContainer").style.display = "none";
    document.getElementById("programTable").classList.remove("blurred");
}
window.showAddProgramForm = showAddProgramForm;

document.getElementById("closeProgramFormBtn")?.addEventListener("click", hideAddProgramForm);
document.getElementById("cancelProgramFormBtn")?.addEventListener("click", hideAddProgramForm);


document.getElementById("addProgramForm")?.addEventListener("submit", function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const programData = Object.fromEntries(formData.entries());

    if (this.dataset.mode === "edit") {
        programData.program_id = this.dataset.program_id;
    }

    const url = this.dataset.mode === "edit" ? "editprogram.php" : "addprogram.php";

    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(programData)
    })
    .then(async res => {
    const text = await res.text();       
    console.log("Raw response from PHP:", text); 
    try {
        return JSON.parse(text);         
    } catch (e) {
        throw new Error("Invalid JSON from server: " + text);
    }
})

    .then(data => {
        if (data.status === "success") {
            hideAddProgramForm();
            this.reset();
            this.dataset.mode = "add";
            document.querySelector("#addProgramContainer .form-title").textContent = "Add Program";
            document.querySelector("#addProgramContainer .form-subtitle").textContent = "Fill out this form to add a program.";
            window.fetchData("program.php", "programTable");
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => console.error("Error:", err));
});


window.editProgram = function(id, name, ins_id) {
    showAddProgramForm();
    const form = document.getElementById("addProgramForm");

    form.program_id.value = id;
    form.program_name.value = name;
    document.getElementById("programInstituteSelect").value = ins_id; // ✅ set select properly

    document.querySelector("#addProgramContainer .form-title").textContent = "Edit Program";
    document.querySelector("#addProgramContainer .form-subtitle").textContent = "Update this program's information.";

    form.dataset.mode = "edit";
    form.dataset.program_id = id;
};



window.deleteProgram = function(id) {
    if (confirm("Are you sure you want to delete this program? (It must have no students enrolled)")) {
        fetch("deleteprogram.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ program_id: id })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                window.fetchData("program.php", "programTable");
            } else {
                alert("Error deleting: " + data.message);
            }
        })
        .catch(err => console.error("Delete error:", err));
    }
};


fetch("get_institutes.php")
    .then(res => res.json())
    .then(institutes => {
        const instituteSelect = document.getElementById("programInstituteSelect");
        institutes.forEach(ins => {
            const option = document.createElement("option");
            option.value = ins.ins_id;
            option.textContent = ins.ins_name;
            instituteSelect?.appendChild(option);
        });
    })
    .catch(err => console.error("Failed to load institutes:", err));
 

   
function showAddYearSemForm() {
    document.getElementById("addYearSemContainer").style.display = "block";
    document.getElementById("yearSemTable").classList.add("blurred");
}
function hideAddYearSemForm() {
    document.getElementById("addYearSemContainer").style.display = "none";
    document.getElementById("yearSemTable").classList.remove("blurred");
}
window.showAddYearSemForm = showAddYearSemForm;

document.getElementById("closeYearSemFormBtn")?.addEventListener("click", hideAddYearSemForm);
document.getElementById("cancelYearSemFormBtn")?.addEventListener("click", hideAddYearSemForm);


document.getElementById("addYearSemForm")?.addEventListener("submit", function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const yearSemData = Object.fromEntries(formData.entries());

    if (this.dataset.mode === "edit") {
        yearSemData.sem_id = this.dataset.sem_id;
    }

    const url = this.dataset.mode === "edit" ? "edityearsem.php" : "addyearsem.php";

    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(yearSemData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            hideAddYearSemForm();
            this.reset();
            this.dataset.mode = "add";
            document.querySelector("#addYearSemContainer .form-title").textContent = "Add School Year / Semester";
            document.querySelector("#addYearSemContainer .form-subtitle").textContent = "Fill out this form to add a school year and semester.";
            window.fetchData("yearSem.php", "yearSemTable");
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => console.error("Error:", err));
});


window.editYearSem = function(id, year_from, year_to, sem_name) {
    showAddYearSemForm();
    const form = document.getElementById("addYearSemForm");

    form.year_from.value = year_from;
    form.year_to.value = year_to;
    form.sem_name.value = sem_name;

    document.querySelector("#addYearSemContainer .form-title").textContent = "Edit School Year / Semester";
    document.querySelector("#addYearSemContainer .form-subtitle").textContent = "Update this record.";

    form.dataset.mode = "edit";
    form.dataset.sem_id = id;
};


window.deleteYearSem = function(id) {
    console.log("deleteYearSem called with id:", id);  
    if (confirm("Are you sure you want to delete this school year/semester?")) {
        const payload = { sem_id: id };
        console.log("Sending payload:", payload); 

        fetch("deleteyearsem.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        })
        .then(res => res.text())
        .then(text => {
            console.log("Raw PHP response:", text); 
            return JSON.parse(text);
        })
        .then(data => {
            if (data.status === "success") {
                window.fetchData("yearSem.php", "yearSemTable");
            } else {
                alert("Error deleting: " + data.message);
            }
        })
        .catch(err => console.error("Delete error:", err));
    }
};

function showAddSubjectForm() {
    document.getElementById("addSubjectContainer").style.display = "block";
    document.getElementById("subjectTable").classList.add("blurred");
}
function hideAddSubjectForm() {
    document.getElementById("addSubjectContainer").style.display = "none";
    document.getElementById("subjectTable").classList.remove("blurred");
}
window.showAddSubjectForm = showAddSubjectForm;

document.getElementById("closeSubjectFormBtn")?.addEventListener("click", hideAddSubjectForm);
document.getElementById("cancelSubjectFormBtn")?.addEventListener("click", hideAddSubjectForm);

document.getElementById("addSubjectForm")?.addEventListener("submit", function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const subjectData = Object.fromEntries(formData.entries());

    if (this.dataset.mode === "edit") {
        subjectData.subject_id = this.dataset.subject_id;
    }

    const url = this.dataset.mode === "edit" ? "editsubject.php" : "addsubject.php";

    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(subjectData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            hideAddSubjectForm();
            this.reset();
            this.dataset.mode = "add";
            document.querySelector("#addSubjectContainer .form-title").textContent = "Add Subject";
            document.querySelector("#addSubjectContainer .form-subtitle").textContent = "Fill out this form to add a subject.";
            window.fetchData("subject.php", "subjectTable");
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => console.error("Error:", err));
});

window.editSubject = function(id, code, name, units, schedule, sem_id) {
    showAddSubjectForm();
    const form = document.getElementById("addSubjectForm");

    form.sub_code.value = code;
    form.subject_name.value = name;
    form.units.value = units;
    form.schedule.value = schedule;
    document.getElementById("subjectSemesterSelect").value = sem_id;

    document.querySelector("#addSubjectContainer .form-title").textContent = "Edit Subject";
    document.querySelector("#addSubjectContainer .form-subtitle").textContent = "Update this subject's information.";

    form.dataset.mode = "edit";
    form.dataset.subject_id = id;
};

window.deleteSubject = function(id) {
    if (confirm("Are you sure you want to delete this subject? (It must have no students enrolled)")) {
        fetch("deletesubject.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ subject_id: id })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                window.fetchData("subject.php", "subjectTable");
            } else {
                alert("Error deleting: " + data.message);
            }
        })
        .catch(err => console.error("Delete error:", err));
    }
};


fetch("yearSem.php")
    .then(res => res.json())
    .then(semesters => {
        const semesterSelect = document.getElementById("subjectSemesterSelect");
        semesters.forEach(sem => {
            const option = document.createElement("option");
            option.value = sem.sem_id;
            option.textContent = `${sem.year_from}-${sem.year_to} ${sem.sem_name}`;
            semesterSelect?.appendChild(option);
        });
    })
    .catch(err => console.error("Failed to load semesters:", err));

        