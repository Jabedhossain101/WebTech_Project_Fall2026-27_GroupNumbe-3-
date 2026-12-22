"use strict";

const form = document.getElementById("shiftForm");
const fields = document.getElementById("shiftFields");
const title = document.getElementById("formTitle");
const save = document.getElementById("saveShift");
const clear = document.getElementById("clearShift");
const refresh = document.getElementById("reloadShifts");
const statusBox = document.getElementById("shiftStatus");
const list = document.getElementById("shiftList");
const empty = document.getElementById("emptyShifts");
const count = document.getElementById("shiftCount");
let editingId = null;
let busy = false;

function message(text, style) {
    statusBox.textContent = text;
    statusBox.className = style;
}

function resetEditor() {
    editingId = null;
    form.reset();
    title.textContent = "Schedule a shift";
    save.textContent = "Schedule Shift";
    clear.textContent = "Reset";
}

function editShift(row) {
    if (busy) return;
    editingId = row.shift_id;
    form.elements.ShiftDate.value = row.shift_date;
    form.elements.ShiftType.value = row.shift_type;
    form.elements.ShiftWard.value = row.ward;
    form.elements.ShiftNotes.value = row.notes;
    title.textContent = "Edit shift";
    save.textContent = "Save changes";
    clear.textContent = "Cancel edit";
    message("", "");
    form.elements.ShiftDate.focus();
}

function cancelShift(row) {
    if (busy) return;
    const question = "Cancel the " + row.shift_type + " shift on " +
        row.shift_date + " in " + row.ward + "? This removes it from your schedule.";
    if (window.confirm(question)) {
        requestShifts("delete", row.shift_id);
    }
}

function addText(parent, tag, text, style) {
    const item = document.createElement(tag);
    item.textContent = text;
    item.className = style;
    parent.appendChild(item);
    return item;
}

function drawShifts(rows) {
    list.textContent = "";
    empty.hidden = rows.length > 0;
    count.textContent = "(" + rows.length + ")";

    for (const row of rows) {
        const item = document.createElement("li");
        item.className = "shift-row";
        const details = addText(item, "div", "", "shift-details");
        addText(details, "strong", row.shift_date + " · " + row.shift_type, "");
        addText(details, "p", row.ward, "");
        if (row.notes) addText(details, "p", row.notes, "notes");

        const buttons = addText(item, "div", "", "shift-buttons");
        const edit = addText(buttons, "button", "Edit", "secondary");
        const cancel = addText(buttons, "button", "Cancel shift", "cancel-shift");
        edit.type = cancel.type = "button";
        edit.addEventListener("click", function () { editShift(row); });
        cancel.addEventListener("click", function () { cancelShift(row); });
        list.appendChild(item);
    }
}

function setBusy(value) {
    busy = value;
    fields.disabled = value;
    refresh.disabled = value;
    list.querySelectorAll("button").forEach(function (button) {
        button.disabled = value;
    });
}

// All four actions use one PHP endpoint and one response format.
function requestShifts(action, id) {
    if (busy) return;
    const data = new FormData();
    data.append("action", action);
    data.append("form_token", form.elements.form_token.value);
    if (id !== null) data.append("shift_id", id);
    if (action === "create" || action === "update") {
        data.append("ShiftDate", form.elements.ShiftDate.value);
        data.append("ShiftType", form.elements.ShiftType.value);
        data.append("ShiftWard", form.elements.ShiftWard.value);
        data.append("ShiftNotes", form.elements.ShiftNotes.value);
    }

    setBusy(true);
    message(action === "list" ? "Loading shifts..." : "Saving...", "");
    const xhttp = new XMLHttpRequest();
    xhttp.open("POST", form.action, true);
    xhttp.responseType = "json";
    xhttp.timeout = 12000;
    xhttp.onload = function () {
        const result = xhttp.response;
        if (xhttp.status === 401) {
            window.location.replace("nurse-login.php");
            return;
        }
        if (!result || !Array.isArray(result.shifts)) {
            message("Expected JSON. Check the PHP shift files and database setup.", "error");
            return;
        }
        if (xhttp.status !== 200 || !result.success) {
            message(result.message || "Could not save the shift.", "error");
            return;
        }
        if (action === "create" || action === "update" ||
            (action === "delete" && editingId === id)) {
            resetEditor();
        }
        drawShifts(result.shifts);
        message(result.message, "success");
    };
    xhttp.onerror = xhttp.ontimeout = function () {
        message("Server unavailable. Refresh the list before trying again.", "error");
    };
    xhttp.onloadend = function () { setBusy(false); };
    xhttp.send(data);
}

form.addEventListener("submit", function (event) {
    event.preventDefault();
    requestShifts(editingId === null ? "create" : "update", editingId);
});
clear.addEventListener("click", function () {
    resetEditor();
    message("", "");
});
refresh.addEventListener("click", function () {
    requestShifts("list", null);
});
requestShifts("list", null);
