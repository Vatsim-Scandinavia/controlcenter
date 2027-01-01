/**
 * The Markdown editor for training reports, showing images in the text itself.
 *
 * The report stays plain Markdown. Each `![alt](url)` is displayed as an image that can be dragged to
 * another line or resized, and both are ordinary edits of the text, so undo and cut/paste just work.
 * The width is a percentage kept in the URL, as in `![alt](/files/abc#w=50)`. The stylesheet applies
 * it wherever the report is rendered, see `_global.scss`.
 */
import type { Editor, Position, TextMarker } from "codemirror";
import EasyMDE from "easymde";

type ImageMarker = TextMarker<{ from: Position; to: Position }>;

const IMAGE = /!\[([^\]]*)\]\(([^()\s]+?)(?:#w=(\d+))?\)/g;
const IMAGE_TYPES = ["image/png", "image/jpeg"];
const MIN_WIDTH = 10;
const MAX_WIDTH = 100;
const WIDTH_STEP = 5;

const imageElements = new WeakMap<object, HTMLElement>();
let draggedImage: { cm: Editor; marker: ImageMarker } | null = null;
let activeUploads = 0;

function createReportEditor(element: HTMLTextAreaElement, imageUploadUrl: string | null): EasyMDE {
    const imageButton = {
        name: "insert-image",
        className: "fa fa-image",
        title: "Insert image",
        action: (editor: EasyMDE) => pickImages((files) => uploadImages(editor.codemirror, files, endOfCurrentLine(editor.codemirror), imageUploadUrl!)),
    };

    const editor = new EasyMDE({
        element,
        status: false,
        toolbar: [
            "bold", "italic", "heading-3", "|",
            "quote", "unordered-list", "ordered-list", "|",
            "link", ...(imageUploadUrl ? [imageButton] : []), "preview", "side-by-side", "fullscreen", "|",
            "guide",
        ],
        insertTexts: {
            link: ["[", "](link)"],
        },
    });

    const cm = editor.codemirror;
    cm.on("changes", showImages);
    cm.on("cursorActivity", highlightSelectedImages);
    enableDropping(cm, imageUploadUrl);
    if (imageUploadUrl) {
        enablePasting(cm, imageUploadUrl);
    }
    showImages(cm);

    return editor;
}

/* Displaying */

/** Make the displayed images match the Markdown. */
function showImages(cm: Editor): void {
    const isCode = (from: Position) => /comment/.test(cm.getTokenTypeAt({ line: from.line, ch: from.ch + 1 }) ?? "");

    cm.operation(() => {
        for (const marker of cm.getAllMarks() as unknown as ImageMarker[]) {
            const element = imageElements.get(marker);
            const range = element && marker.find();
            if (!element || !range) {
                continue;
            }

            const text = cm.getRange(range.from, range.to);
            const [image] = text.matchAll(IMAGE);
            if (image?.[0] === text && !isCode(range.from)) {
                updateImageElement(element, image);
            } else {
                marker.clear();
            }
        }

        for (let line = cm.firstLine(); line <= cm.lastLine(); line++) {
            for (const image of cm.getLine(line).matchAll(IMAGE)) {
                const from = { line, ch: image.index };
                const to = { line, ch: image.index + image[0].length };
                if (isCode(from) || cm.findMarks(from, to).some((marker) => imageElements.has(marker))) {
                    continue;
                }

                const element = document.createElement("span");
                const marker = cm.markText(from, to, { replacedWith: element }) as unknown as ImageMarker;
                imageElements.set(marker, element);
                buildImageElement(cm, marker, element);
                updateImageElement(element, image);
            }
        }
    });
}

function highlightSelectedImages(cm: Editor): void {
    const from = cm.indexFromPos(cm.getCursor("from"));
    const to = cm.indexFromPos(cm.getCursor("to"));

    for (const marker of cm.getAllMarks() as unknown as ImageMarker[]) {
        const range = imageElements.has(marker) && marker.find();
        if (range) {
            const isSelected = from <= cm.indexFromPos(range.from) && to >= cm.indexFromPos(range.to);
            imageElements.get(marker)!.classList.toggle("selected", isSelected);
        }
    }
}

function buildImageElement(cm: Editor, marker: ImageMarker, element: HTMLElement): void {
    element.className = "editor-image";

    const img = document.createElement("img");
    img.title = "Drag to move";
    img.addEventListener("load", () => marker.changed());
    img.addEventListener("error", () => marker.changed());
    img.addEventListener("click", () => {
        const range = marker.find();
        if (range) {
            cm.setSelection(range.from, range.to);
            cm.focus();
        }
    });
    img.addEventListener("dragstart", (event) => {
        draggedImage = { cm, marker };
        event.dataTransfer!.effectAllowed = "move";
    });
    img.addEventListener("dragend", () => {
        draggedImage = null;
    });

    element.append(img, createResizeHandle(cm, marker, element));
}

function updateImageElement(element: HTMLElement, [, alt, url, width]: RegExpMatchArray): void {
    const img = element.querySelector("img")!;
    if (img.getAttribute("src") !== url) {
        img.src = url;
    }
    img.alt = alt;
    setElementWidth(element, width ? Number(width) : null);
}

/* Resizing */

function createResizeHandle(cm: Editor, marker: ImageMarker, element: HTMLElement): HTMLElement {
    const handle = document.createElement("span");
    handle.className = "editor-image-handle";
    handle.title = "Drag to resize";
    handle.tabIndex = 0;
    handle.setAttribute("role", "slider");
    handle.setAttribute("aria-label", "Image width in percent");
    handle.setAttribute("aria-valuemin", String(MIN_WIDTH));
    handle.setAttribute("aria-valuemax", String(MAX_WIDTH));

    const lineWidth = () => element.closest("pre")!.clientWidth;
    const toWidth = (pixels: number) => {
        const steps = Math.round(((pixels / lineWidth()) * 100) / WIDTH_STEP);
        return Math.min(MAX_WIDTH, Math.max(MIN_WIDTH, steps * WIDTH_STEP));
    };

    handle.addEventListener("pointerdown", (event) => {
        if (event.button !== 0) {
            return;
        }
        event.preventDefault();
        handle.focus();
        handle.setPointerCapture(event.pointerId);

        const startX = event.clientX;
        const startPixels = element.offsetWidth;
        const startWidth = element.style.width ? parseInt(element.style.width) : null;
        let width = startWidth;

        const listeners = new AbortController();
        const options = { signal: listeners.signal };
        const cancel = () => {
            listeners.abort();
            setElementWidth(element, startWidth);
            marker.changed();
        };

        handle.addEventListener("pointermove", (move) => {
            width = toWidth(startPixels + move.clientX - startX);
            setElementWidth(element, width);
            marker.changed();
        }, options);
        handle.addEventListener("pointerup", () => {
            listeners.abort();
            if (width !== null && width !== startWidth) {
                saveWidth(cm, marker, width);
            }
        }, options);
        handle.addEventListener("pointercancel", cancel, options);
        handle.addEventListener("keydown", (key) => {
            if (key.key === "Escape") {
                key.stopPropagation();
                cancel();
            }
        }, options);
    });

    handle.addEventListener("keydown", (event) => {
        const direction = { ArrowLeft: -1, ArrowDown: -1, ArrowRight: 1, ArrowUp: 1 }[event.key];
        if (direction) {
            event.preventDefault();
            const step = (direction * WIDTH_STEP * lineWidth()) / 100;
            saveWidth(cm, marker, toWidth(element.offsetWidth + step));
        }
    });

    return handle;
}

function setElementWidth(element: HTMLElement, width: number | null): void {
    element.style.width = width ? `${width}%` : "";

    const handle = element.querySelector(".editor-image-handle")!;
    handle.setAttribute("aria-valuenow", String(width ?? MAX_WIDTH));
    handle.setAttribute("aria-valuetext", width ? `${width}%` : "Original size");
}

/** Only replaces the width in the URL, which keeps the image element, and with it the focus, in place. */
function saveWidth(cm: Editor, marker: ImageMarker, width: number): void {
    const range = marker.find();
    if (!range) {
        return;
    }

    const urlEnd = range.to.ch - 1;
    const currentWidth = cm.getRange(range.from, { line: range.to.line, ch: urlEnd }).match(/#w=\d+$/)?.[0] ?? "";
    cm.replaceRange(
        `#w=${width}`,
        { line: range.to.line, ch: urlEnd - currentWidth.length },
        { line: range.to.line, ch: urlEnd },
        "+resize",
    );
}

/* Moving and inserting */

function endOfCurrentLine(cm: Editor): Position {
    const { line } = cm.getCursor();

    return { line, ch: cm.getLine(line).length };
}

/** Put images on a line of their own, at the start or the end of an existing line. */
function insertImages(cm: Editor, position: Position, markdown: string): void {
    const line = cm.getLine(position.line);
    const isAtEnd = position.ch > 0;
    cm.replaceRange(isAtEnd ? `\n${markdown}` : `${markdown}\n`, { line: position.line, ch: isAtEnd ? line.length : 0 });
}

function moveImage(source: { cm: Editor; marker: ImageMarker }, cm: Editor, position: Position): void {
    const range = source.marker.find();
    if (!range) {
        return;
    }
    const markdown = source.cm.getRange(range.from, range.to);

    // One operation, so that a single undo brings the image back
    cm.operation(() => {
        insertImages(cm, position, markdown);

        const { from, to } = source.marker.find()!;
        const isAlone = source.cm.getLine(from.line).trim() === markdown;
        if (!isAlone) {
            source.cm.replaceRange("", from, to);
        } else if (from.line < source.cm.lastLine()) {
            source.cm.replaceRange("", { line: from.line, ch: 0 }, { line: from.line + 1, ch: 0 });
        } else if (from.line > source.cm.firstLine()) {
            source.cm.replaceRange("", { line: from.line - 1, ch: source.cm.getLine(from.line - 1).length }, { line: from.line, ch: source.cm.getLine(from.line).length });
        } else {
            source.cm.setValue("");
        }
    });
}

function enableDropping(cm: Editor, uploadUrl: string | null): void {
    const indicator = ["editor-drop-before", "editor-drop-after"];
    const clearIndicator = () => cm.eachLine((line) => indicator.forEach((name) => cm.removeLineClass(line, "wrap", name)));

    const findTarget = (event: DragEvent) => {
        const line = Math.min(cm.lineAtHeight(event.clientY, "window"), cm.lastLine());
        const middle = (cm.heightAtLine(line, "window") + cm.heightAtLine(line + 1, "window")) / 2;
        const length = cm.getLine(line).length;

        return { line, ch: event.clientY > middle ? length : 0 };
    };
    const accepts = (event: DragEvent) => draggedImage || (uploadUrl && event.dataTransfer?.types.includes("Files"));

    cm.on("dragover", (_, event) => {
        if (!accepts(event)) {
            return;
        }
        event.preventDefault();
        const target = findTarget(event);
        clearIndicator();
        cm.addLineClass(target.line, "wrap", indicator[target.ch > 0 ? 1 : 0]);
    });

    cm.on("dragleave", (_, event) => {
        if (!cm.getWrapperElement().contains(event.relatedTarget as Node | null)) {
            clearIndicator();
        }
    });

    cm.on("drop", (_, event) => {
        clearIndicator();
        if (!accepts(event)) {
            return;
        }
        event.preventDefault();
        if (draggedImage) {
            moveImage(draggedImage, cm, findTarget(event));
            draggedImage = null;
        } else {
            uploadImages(cm, [...event.dataTransfer!.files], findTarget(event), uploadUrl!);
        }
    });
}

/* Uploading */

function pickImages(onPick: (files: File[]) => void): void {
    const input = document.createElement("input");
    input.type = "file";
    input.accept = IMAGE_TYPES.join(",");
    input.multiple = true;
    input.addEventListener("change", () => onPick([...input.files!]));
    input.click();
}

function enablePasting(cm: Editor, uploadUrl: string): void {
    cm.on("paste", (_, event) => {
        const clipboard = (event as ClipboardEvent).clipboardData;
        // Office programs add a picture of the copied text, in which case the text is what's wanted
        if (!clipboard?.files.length || clipboard.types.includes("text/plain")) {
            return;
        }
        event.preventDefault();
        uploadImages(cm, [...clipboard.files], endOfCurrentLine(cm), uploadUrl);
    });
}

async function uploadImages(cm: Editor, files: File[], position: Position, uploadUrl: string): Promise<void> {
    showError(cm, null);
    if (files.some((file) => !IMAGE_TYPES.includes(file.type))) {
        showError(cm, "Only PNG and JPEG images can be inserted in the text.");
        return;
    }

    const placeholder = document.createElement("span");
    placeholder.className = "text-muted";
    placeholder.textContent = "Uploading image… ";
    // The bookmark follows the text, so it's safe to keep writing during the upload
    const bookmark = cm.setBookmark(position, { widget: placeholder });

    setActiveUploads(activeUploads + 1);
    const results = await Promise.allSettled(files.map((file) => uploadImage(file, uploadUrl)));
    setActiveUploads(activeUploads - 1);

    const target = bookmark.find() as unknown as Position | undefined;
    bookmark.clear();

    const images = results.filter((result) => result.status === "fulfilled").map((result) => result.value);
    if (images.length && target) {
        insertImages(cm, target, images.join("\n"));
    }

    const failure = results.find((result) => result.status === "rejected");
    if (failure) {
        showError(cm, failure.reason.message);
    }
}

/** Upload an image and return the Markdown that shows it. */
async function uploadImage(file: File, uploadUrl: string): Promise<string> {
    const body = new FormData();
    body.append("file", file);

    const response = await fetch(uploadUrl, {
        method: "POST",
        headers: {
            Accept: "application/json",
            "X-CSRF-TOKEN": document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')!.content,
        },
        body,
    });
    const data = await response.json().catch(() => null);
    if (!response.ok || !data?.url) {
        throw new Error(data?.message || `${file.name} could not be uploaded.`);
    }

    const alt = file.name.replace(/\.[^.]*$/, "").replace(/[[\]\\]/g, "");

    return `![${alt}](${data.url})`;
}

/** Saving during an upload would leave the image out of the report. */
function setActiveUploads(count: number): void {
    activeUploads = count;
    document.querySelectorAll<HTMLButtonElement>('form button[type="submit"]').forEach((button) => {
        button.disabled = count > 0;
    });
}

function showError(cm: Editor, message: string | null): void {
    const container = cm.getWrapperElement().closest(".EasyMDEContainer")!;
    container.querySelector(".editor-image-error")?.remove();

    if (message) {
        const error = document.createElement("span");
        error.className = "editor-image-error text-danger";
        error.setAttribute("role", "alert");
        error.textContent = message;
        container.append(error);
    }
}

declare global {
    interface Window {
        createReportEditor: typeof createReportEditor;
    }
}

window.createReportEditor = createReportEditor;
