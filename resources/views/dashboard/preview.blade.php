
<div class="flex h-full min-h-0 flex-col bg-gray-50">

    <!-- Preview header -->
    <div class="flex h-[60px] shrink-0 items-center border-b border-gray-200 bg-white px-5">
        <h2 class="font-bold">Website Preview</h2>
    </div>

    <!-- Website generation controls -->
    <div class="shrink-0 border-b border-gray-200 bg-white p-4">

        <form
            id="website-generation-form"
            action="{{ route('chats.generate') }}"
            method="POST"
            class="flex flex-col gap-3"
        >
            @csrf

            @if ($activeConversation)
                <input
                    type="hidden"
                    name="conversation_id"
                    value="{{ $activeConversation->id }}"
                >
            @endif

            <!-- Stores the selected section's HTML -->
            <input
                type="hidden"
                name="selected_html"
                id="selected-html"
                value=""
            >

            <textarea
                name="message"
                rows="3"
                required
                placeholder="Describe the website you want to generate or the changes you want to make..."
                class="w-full resize-none rounded-lg border border-gray-300 p-3 text-sm outline-none focus:border-blue-600"
            ></textarea>

            <div class="flex items-center justify-between gap-3">

                <p
                    id="selection-status"
                    class="text-xs text-gray-500"
                >
                    Hover over a website section to select it.
                </p>

                <button
                    id="generate-button"
                    type="submit"
                    class="shrink-0 cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Generate Website
                </button>

            </div>

            <p
                id="generation-error"
                class="hidden text-sm text-red-600"
            ></p>

        </form>

    </div>

    <!-- Website preview -->
    <div class="min-h-0 flex-1 p-4">

        <iframe
            id="website-preview"
            title="Generated website preview"
            class="h-full w-full rounded-lg border border-gray-200 bg-white"
            sandbox="allow-same-origin"
            srcdoc="{{ $generatedHtml ?? '<h1 style=&quot;font-family:Arial;text-align:center;margin-top:100px&quot;>Your generated website will appear here.</h1>' }}"
        ></iframe>

    </div>

</div>

<script>
    // --------------------------------------------------
    // WEBSITE GENERATION REQUEST
    // --------------------------------------------------

    const generationForm = document.getElementById(
        'website-generation-form'
    );

    const generateButton = document.getElementById(
        'generate-button'
    );

    const generationError = document.getElementById(
        'generation-error'
    );

    generationForm.addEventListener('submit', async function(event) {

        event.preventDefault();

        generateButton.disabled = true;
        generateButton.textContent = 'Generating...';

        generationError.classList.add('hidden');

        try {

            const response = await fetch(generationForm.action, {
                method: 'POST',

                headers: {
                    'Accept': 'application/json'
                },

                body: new FormData(generationForm)
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.error ||
                    data.message ||
                    'Something went wrong while generating the website.'
                );
            }

            // Reload the dashboard with the saved conversation.
            window.location.href = data.redirect_url;

        } catch (error) {

            generationError.textContent = error.message;
            generationError.classList.remove('hidden');

            generateButton.disabled = false;
            generateButton.textContent = 'Generate Website';
        }

    });


    // --------------------------------------------------
    // WEBSITE SECTION SELECTION
    // --------------------------------------------------

    const previewFrame = document.getElementById(
        'website-preview'
    );

    const selectedHtmlInput = document.getElementById(
        'selected-html'
    );

    const selectionStatus = document.getElementById(
        'selection-status'
    );

    let selectedElement = null;

    // Store the original inline styles so we can restore them.
    const originalStyles = new WeakMap();

    function rememberOriginalStyles(element) {

        if (!originalStyles.has(element)) {

            originalStyles.set(element, {
                outline: element.style.outline,
                outlineOffset: element.style.outlineOffset,
                cursor: element.style.cursor
            });

        }

    }

    function restoreOriginalStyles(element) {

        const original = originalStyles.get(element);

        if (!original) {
            return;
        }

        element.style.outline = original.outline;
        element.style.outlineOffset = original.outlineOffset;
        element.style.cursor = original.cursor;

    }

    function highlightElement(element, color) {

        rememberOriginalStyles(element);

        element.style.setProperty(
            'outline',
            `2px solid ${color}`,
            'important'
        );

        element.style.setProperty(
            'outline-offset',
            '-2px',
            'important'
        );

        element.style.setProperty(
            'cursor',
            'pointer',
            'important'
        );

    }


    // Called whenever the iframe loads or its HTML changes.
    function enableSectionSelection() {

        let previewDocument;

        try {

            previewDocument = previewFrame.contentDocument;

        } catch (error) {

            console.error('Cannot access preview document:', error);
            return;

        }

        if (!previewDocument || !previewDocument.body) {
            return;
        }

        selectedElement = null;
        selectedHtmlInput.value = '';

        selectionStatus.textContent =
            'Hover over a website section to select it.';

        // Prefer meaningful website sections.
        const selector =
            'header, nav, main, section, article, aside, footer';

        let selectableElements = Array.from(
            previewDocument.querySelectorAll(selector)
        );

        // If the generated HTML doesn't use semantic elements,
        // fall back to the direct children of the body.
        if (selectableElements.length === 0) {

            selectableElements = Array.from(
                previewDocument.body.children
            );

        }

        // Find the nearest selectable element.
        function findSelectableElement(target) {

            let element = target.nodeType === 1
                ? target
                : target.parentElement;

            while (element && element !== previewDocument.body) {

                if (selectableElements.includes(element)) {
                    return element;
                }

                element = element.parentElement;
            }

            return null;
        }

        // Mouse enters a website section.
        previewDocument.addEventListener('mouseover', function(event) {

            const element = findSelectableElement(event.target);

            if (!element || element === selectedElement) {
                return;
            }

            // Don't highlight elements that aren't in our selection list.
            if (!selectableElements.includes(element)) {
                return;
            }

            if (!element.contains(event.relatedTarget)) {
                highlightElement(element, '#2563eb');
            }

        });

        // Mouse leaves a website section.
        previewDocument.addEventListener('mouseout', function(event) {

            const element = findSelectableElement(event.target);

            if (!element || element === selectedElement) {
                return;
            }

            if (!element.contains(event.relatedTarget)) {
                restoreOriginalStyles(element);
            }

        });

        // User clicks a website section.
        previewDocument.addEventListener('click', function(event) {

            const element = findSelectableElement(event.target);

            if (!element || !selectableElements.includes(element)) {
                return;
            }

            // Prevent links and other default actions inside the preview.
            event.preventDefault();
            event.stopPropagation();

            // Remove the previous selection.
            if (selectedElement) {
                restoreOriginalStyles(selectedElement);
            }

            selectedElement = element;

            // Highlight the selected section in green.
            highlightElement(selectedElement, '#16a34a');

            // Store the complete HTML of the selected element.
            selectedHtmlInput.value = selectedElement.outerHTML;

            selectionStatus.textContent =
                `Selected: <${selectedElement.tagName.toLowerCase()}>. This section will be included with your next request.`;

        }, true);

    }

    // Enable selection once the preview has loaded.
    previewFrame.addEventListener('load', enableSectionSelection);


</script>
