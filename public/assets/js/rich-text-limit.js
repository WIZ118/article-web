function bindRichTextLimit(editor, textarea) {
  const maxLength = textarea.maxLength;
  const editable = editor.ui.view.editable.element;
  const feedback = document.createElement("div");
  feedback.id = `${textarea.id}-length-error`;
  feedback.className = "small text-danger mt-1";
  feedback.setAttribute("aria-live", "polite");
  editor.ui.view.element.after(feedback);
  const describedBy = editable.getAttribute("aria-describedby");
  editable.setAttribute("aria-describedby", [describedBy, feedback.id].filter(Boolean).join(" "));

  const exceedsLimit = (value) => {
    if (value.length <= maxLength) return false;
    let length = 0;
    for (const character of value) {
      if (++length > maxLength) return true;
    }
    return false;
  };

  const showError = (exceeded) => {
    feedback.textContent = exceeded ? `Content must be ${maxLength.toLocaleString()} characters or fewer, including formatting.` : "";
  };

  editor.editing.view.document.on("clipboardInput", (event, data) => {
    if (exceedsLimit(data.dataTransfer.getData("text/plain")) ||
        exceedsLimit(data.dataTransfer.getData("text/html"))) {
      event.stop();
      showError(true);
    }
  }, { priority: "high" });

  editor.model.document.on("change:data", () => {
    showError(exceedsLimit(editor.getData()));
  });

  return () => {
    const data = editor.getData();
    const exceeded = exceedsLimit(data);
    showError(exceeded);
    if (exceeded) {
      editor.editing.view.focus();
      return false;
    }

    textarea.value = data;
    return true;
  };
}
