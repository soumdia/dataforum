import {
    createIcons,
    ArrowRight,
    AlertTriangle,
    BarChart3,
    BookOpen,
    Check,
    ChevronRight,
    Code2,
    Database,
    GitBranch,
    Menu,
    Moon,
    Search,
    Sun,
    X,
    BadgeCheck,
    ChevronLeft,
    ClipboardCopy,
    FileWarning,
    Flag,
    GitPullRequest,
    Layers,
    Printer,
    Target,
    LayoutDashboard,
    Download,
    FolderKanban,
} from 'lucide';

const icons = {
    ArrowRight,
    AlertTriangle,
    BarChart3,
    BookOpen,
    Check,
    ChevronRight,
    Code2,
    Database,
    GitBranch,
    Menu,
    Moon,
    Search,
    Sun,
    X,
    BadgeCheck,
    ChevronLeft,
    ClipboardCopy,
    FileWarning,
    Flag,
    GitPullRequest,
    Layers,
    Printer,
    Target,
    LayoutDashboard,
    Download,
    FolderKanban,
};

const renderIcons = () => createIcons({ icons });
renderIcons();

const themeButton = document.querySelector('[data-theme-toggle]');
const themePreferenceForm = document.querySelector('[data-theme-preference-form]');
const themeStatus = document.querySelector('[data-theme-status]');
const setTheme = (theme) => {
    document.documentElement.dataset.theme = theme;
    themeButton?.setAttribute('aria-label', theme === 'dark' ? 'Passer au thème clair' : 'Passer au thème sombre');
    themeButton?.setAttribute('title', theme === 'dark' ? 'Passer au thème clair' : 'Passer au thème sombre');
    if (themeButton) {
        themeButton.innerHTML = `<i data-lucide="${theme === 'dark' ? 'sun' : 'moon'}"></i>`;
        renderIcons();
    }
};

setTheme(document.documentElement.dataset.theme);

const methodologyWizard = document.querySelector('[data-methodology-wizard]');
if (methodologyWizard) {
    const questions = [...methodologyWizard.querySelectorAll('[data-wizard-question]')];
    const backButton = methodologyWizard.querySelector('[data-question-back]');
    const nextButton = methodologyWizard.querySelector('[data-question-next]');
    const submitButton = methodologyWizard.querySelector('[data-question-submit]');
    const progress = methodologyWizard.querySelector('[data-question-progress]');
    const status = methodologyWizard.querySelector('[data-question-status]');
    const prioritySelect = methodologyWizard.querySelector('[data-priority-select]');
    const priorityOptions = JSON.parse(methodologyWizard.dataset.priorityOptions);
    const selectedObjective = methodologyWizard.querySelector('input[name="problem_type"]:checked');
    let activeQuestion = Math.min(Number(methodologyWizard.dataset.startQuestion) || 0, questions.length - 1);

    const updatePriorityOptions = (problemType, selectedValue = '') => {
        prioritySelect.replaceChildren(new Option('Choisir un critère', ''));
        Object.entries(priorityOptions[problemType] ?? {}).forEach(([value, label]) => {
            const option = new Option(label, value);
            option.selected = value === selectedValue;
            prioritySelect.add(option);
        });
    };

    if (selectedObjective) {
        updatePriorityOptions(selectedObjective.value, prioritySelect.value || methodologyWizard.dataset.selectedPriority);
    }

    const showQuestion = (index) => {
        activeQuestion = index;
        questions.forEach((question, questionIndex) => {
            question.hidden = questionIndex !== activeQuestion;
        });
        backButton.hidden = activeQuestion === 0;
        nextButton.hidden = activeQuestion === questions.length - 1;
        submitButton.hidden = activeQuestion !== questions.length - 1;
        progress.value = activeQuestion + 1;
        status.textContent = `Question ${activeQuestion + 1} sur ${questions.length}`;
    };

    const validateQuestion = (question) => {
        for (const control of question.querySelectorAll('input[required], select[required]')) {
            if (!control.checkValidity()) {
                control.reportValidity();
                return false;
            }
        }

        return true;
    };

    methodologyWizard.querySelectorAll('input[name="problem_type"]').forEach((input) => {
        input.addEventListener('change', () => updatePriorityOptions(input.value));
    });

    nextButton.addEventListener('click', () => {
        if (validateQuestion(questions[activeQuestion])) showQuestion(activeQuestion + 1);
    });
    backButton.addEventListener('click', () => showQuestion(activeQuestion - 1));
    methodologyWizard.addEventListener('submit', () => {
        questions.forEach((question) => {
            question.hidden = false;
        });
    });
    showQuestion(activeQuestion);
}

themeButton?.addEventListener('click', () => {
    const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    setTheme(theme);
    try {
        localStorage.setItem('dataforum-theme', theme);
    } catch (error) {
        console.warn('Le thème ne peut pas être enregistré dans ce navigateur.', error);
    }

    if (themePreferenceForm) {
        const csrfToken = themePreferenceForm.querySelector('input[name="_token"]').value;
        fetch(themePreferenceForm.action, {
            method: 'PATCH',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ theme }),
        }).then((response) => {
            if (!response.ok) throw new Error(`Enregistrement du thème refusé (${response.status}).`);
            if (themeStatus) themeStatus.textContent = 'Préférence de thème enregistrée.';
        }).catch((error) => {
            console.error('La préférence de thème du compte n’a pas pu être enregistrée.', error);
            if (themeStatus) themeStatus.textContent = 'Impossible d’enregistrer le thème dans votre compte.';
        });
    }
});

const dialog = document.querySelector('[data-search-dialog]');
const searchInput = dialog?.querySelector('input');
const searchStatus = dialog?.querySelector('[data-search-status]');
const searchResults = dialog?.querySelector('[data-search-results]');
const searchEnabled = dialog?.dataset.searchEnabled === 'true';
let searchTimer;
let searchController;

const renderSearchSuggestions = (fiches, resultsUrl, groups = {}) => {
    if (!searchResults || !searchStatus) return;
    searchResults.replaceChildren();

    const parcours = groups.parcours ?? [];
    const glossaryTerms = groups.glossaire ?? [];
    const projets = groups.projets ?? [];

    if (fiches.length === 0 && parcours.length === 0 && glossaryTerms.length === 0 && projets.length === 0) {
        searchStatus.textContent = 'Aucune fiche, parcours, projet ou définition ne correspond à cette recherche.';
        return;
    }

    searchStatus.textContent = 'Résultats';

    const appendGroup = (label, items, includeMetadata = false) => {
        if (items.length === 0) return;

        const group = document.createElement('section');
        const heading = document.createElement('h2');
        heading.className = 'search-suggestion-heading';
        heading.textContent = label;
        const list = document.createElement('ul');
        list.className = 'search-suggestion-list';

        items.forEach((itemData) => {
            const item = document.createElement('li');
            const link = document.createElement('a');
            link.className = 'search-suggestion';
            link.href = itemData.url;

            const title = document.createElement('strong');
            title.textContent = itemData.title;
            const summary = document.createElement('span');
            summary.textContent = itemData.summary;
            link.append(title, summary);

            if (includeMetadata) {
                const metadata = document.createElement('small');
                metadata.textContent = itemData.verified ? `${itemData.level} · Vérifiée` : itemData.level;
                link.append(metadata);
            }

            item.append(link);
            list.append(item);
        });

        group.append(heading, list);
        searchResults.append(group);
    };

    appendGroup('Fiches', fiches, true);
    appendGroup('Parcours', parcours);
    appendGroup('Projets complets', projets);
    appendGroup('Glossaire', glossaryTerms);

    const allResults = document.createElement('a');
    allResults.className = 'search-all-results';
    allResults.href = resultsUrl;
    allResults.textContent = 'Voir tous les résultats';
    searchResults.append(allResults);
};

const updateSearchSuggestions = async () => {
    if (!searchInput || !searchStatus || !searchResults || !searchEnabled) return;
    const query = searchInput.value.trim();
    searchController?.abort();

    if (query.length < 2) {
        searchResults.replaceChildren();
        searchStatus.textContent = 'Saisissez au moins deux caractères.';
        return;
    }

    searchStatus.textContent = 'Recherche en cours…';
    searchController = new AbortController();
    const url = new URL(dialog.dataset.searchSuggestionsUrl, window.location.origin);
    url.searchParams.set('q', query);

    try {
        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            signal: searchController.signal,
        });
        if (!response.ok) throw new Error(`La recherche a échoué (${response.status}).`);

        const data = await response.json();
        renderSearchSuggestions(data.fiches, data.results_url, data.groups);
    } catch (error) {
        if (error.name === 'AbortError') return;
        console.error('Les suggestions de recherche ne sont pas disponibles.', error);
        searchResults.replaceChildren();
        searchStatus.textContent = 'La recherche est temporairement indisponible. Réessayez dans un instant.';
    }
};

const openSearch = () => {
    if (!dialog) return;
    dialog.hidden = false;
    searchInput?.focus();
};
const closeSearch = () => {
    if (!dialog) return;
    dialog.hidden = true;
    searchController?.abort();
};

searchInput?.addEventListener('input', () => {
    searchController?.abort();
    window.clearTimeout(searchTimer);
    searchTimer = window.setTimeout(updateSearchSuggestions, 160);
});

document.querySelectorAll('[data-search-open]').forEach((button) => {
    button.addEventListener('click', openSearch);
});
dialog?.querySelectorAll('[data-search-close]').forEach((button) => {
    button.addEventListener('click', closeSearch);
});
dialog?.addEventListener('click', (event) => {
    if (event.target === dialog) closeSearch();
});

document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        dialog?.hidden ? openSearch() : closeSearch();
    }
    if (event.key === 'Escape') closeSearch();
});

const KEYWORDS = {
    python: new Set(["False", "None", "True", "and", "as", "assert", "break", "class", "continue", "def", "del", "elif", "else", "except", "finally", "for", "from", "global", "if", "import", "in", "is", "lambda", "not", "or", "pass", "raise", "return", "try", "while", "with", "yield"]),
    r: new Set(["if", "else", "for", "while", "repeat", "function", "return", "next", "break", "in", "TRUE", "FALSE", "NULL", "NA", "NaN", "Inf", "library", "require"]),
    // SQL : comparaison en majuscules, les mots-clés s'écrivent dans les deux casses.
    sql: new Set(["SELECT", "FROM", "WHERE", "AND", "OR", "NOT", "IN", "IS", "NULL", "AS", "ON", "JOIN", "INNER", "LEFT", "RIGHT", "FULL", "OUTER", "CROSS", "GROUP", "BY", "ORDER", "HAVING", "LIMIT", "OFFSET", "DISTINCT", "INSERT", "INTO", "VALUES", "UPDATE", "SET", "DELETE", "CREATE", "TABLE", "VIEW", "INDEX", "PRIMARY", "KEY", "FOREIGN", "REFERENCES", "WITH", "OVER", "PARTITION", "UNION", "ALL", "CASE", "WHEN", "THEN", "ELSE", "END", "ASC", "DESC", "BETWEEN", "LIKE", "EXISTS", "EXPLAIN", "ANALYZE", "BEGIN", "COMMIT", "ROLLBACK", "GRANT", "REVOKE", "MATERIALIZED", "TRIGGER", "FUNCTION", "RETURNS", "DEFAULT", "UNIQUE", "CHECK", "CONSTRAINT", "ALTER", "DROP"]),
    java: new Set(["public", "private", "protected", "class", "interface", "extends", "implements", "static", "final", "void", "new", "return", "if", "else", "for", "while", "do", "switch", "case", "break", "continue", "try", "catch", "finally", "throw", "throws", "import", "package", "this", "super", "null", "true", "false", "int", "long", "double", "float", "boolean", "char", "String", "var", "record", "enum", "abstract"]),
    bash: new Set(["if", "then", "else", "elif", "fi", "for", "in", "do", "done", "while", "case", "esac", "function", "return", "export", "echo", "cd", "ls", "mkdir", "git", "pip", "conda", "docker", "python", "Rscript", "sudo", "cat", "grep"]),
    dockerfile: new Set(["FROM", "RUN", "COPY", "ADD", "WORKDIR", "CMD", "ENTRYPOINT", "ENV", "EXPOSE", "ARG", "LABEL", "USER", "VOLUME"]),
};
const TOKEN_PATTERNS = {
    python: /(#.*$)|("(?:[^"\\]|\\.)*"?|'(?:[^'\\]|\\.)*'?)|(\b\d+(?:\.\d+)?(?:[eE][+-]?\d+)?\b)|([A-Za-z_][A-Za-z0-9_]*)/g,
    r: /(#.*$)|("(?:[^"\\]|\\.)*"?|'(?:[^'\\]|\\.)*'?)|(\b\d+(?:\.\d+)?(?:[eE][+-]?\d+)?L?\b)|([A-Za-z.][A-Za-z0-9._]*)/g,
    sql: /(--.*$)|('(?:[^'\\]|\\.)*'?)|(\b\d+(?:\.\d+)?\b)|([A-Za-z_][A-Za-z0-9_]*)/g,
    java: /(\/\/.*$)|("(?:[^"\\]|\\.)*"?|'(?:[^'\\]|\\.)*'?)|(\b\d+(?:\.\d+)?[LlFfDd]?\b)|([A-Za-z_][A-Za-z0-9_]*)/g,
    bash: /(#.*$)|("(?:[^"\\]|\\.)*"?|'[^']*'?)|(\b\d+\b)|([A-Za-z_][A-Za-z0-9_-]*)/g,
    dockerfile: /(#.*$)|("(?:[^"\\]|\\.)*"?)|(\b\d+\b)|([A-Za-z_][A-Za-z0-9_]*)/g,
};
const isKeyword = (keywords, language, identifier) => keywords.has(language === "sql" ? identifier.toUpperCase() : identifier);

const highlightLine = (text, language, parameterHelp) => {
    const pattern = TOKEN_PATTERNS[language] ?? TOKEN_PATTERNS.python;
    const keywords = KEYWORDS[language] ?? KEYWORDS.python;
    const fragment = document.createDocumentFragment();
    const span = (className, value) => {
        const element = document.createElement("span");
        element.className = className;
        element.textContent = value;
        return element;
    };
    let cursor = 0;
    pattern.lastIndex = 0;

    for (const match of text.matchAll(pattern)) {
        if (match.index > cursor) fragment.append(text.slice(cursor, match.index));
        const [token, comment, string, number, identifier] = match;

        if (comment) {
            fragment.append(span("code-comment", token));
        } else if (string) {
            fragment.append(span("code-value", token));
        } else if (number) {
            fragment.append(span("code-value", token));
        } else if (identifier && Object.hasOwn(parameterHelp, identifier)) {
            const tooltip = document.createElement("abbr");
            tooltip.className = "code-parameter";
            tooltip.textContent = token;
            tooltip.title = parameterHelp[identifier];
            tooltip.setAttribute("aria-label", `${token} : ${parameterHelp[identifier]}`);
            fragment.append(tooltip);
        } else if (identifier && isKeyword(keywords, language, identifier)) {
            fragment.append(span("code-keyword", token));
        } else if (identifier && /^\s*\(/.test(text.slice(match.index + token.length))) {
            fragment.append(span("code-function", token));
        } else {
            fragment.append(token);
        }
        cursor = match.index + token.length;
    }
    if (cursor < text.length) fragment.append(text.slice(cursor));

    return fragment;
};

document.querySelectorAll(".code-block[data-language]").forEach((codeBlock) => {
    let parameterHelp = {};
    try {
        parameterHelp = JSON.parse(codeBlock.dataset.parameterHelp ?? "{}") ?? {};
    } catch (error) {
        console.warn("Aide des paramètres illisible.", error);
    }
    const language = codeBlock.dataset.language ?? "python";

    codeBlock.querySelectorAll(".code-text").forEach((line) => {
        const text = line.dataset.rawLine ?? line.textContent;
        if (text === "") return;
        line.replaceChildren(highlightLine(text, language, parameterHelp));
    });
});

document.querySelectorAll('[data-code-range]').forEach((button) => {
    button.addEventListener('click', () => {
        const codeBlock = button.closest('.fiche-section')?.querySelector('.code-block');
        if (!codeBlock) return;

        codeBlock.querySelectorAll('.code-line').forEach((line) => line.classList.remove('is-highlighted'));
        const [start, end] = button.dataset.codeRange.split('-').map(Number);
        const firstLine = codeBlock.querySelector(`[data-code-line="${start}"]`);

        for (let lineNumber = start; lineNumber <= end; lineNumber += 1) {
            codeBlock.querySelector(`[data-code-line="${lineNumber}"]`)?.classList.add('is-highlighted');
        }

        const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
        firstLine?.scrollIntoView({ block: 'nearest', behavior });
    });
});

const copyStatus = document.querySelector('[data-copy-status]');
const copyCode = async (withoutComments) => {
    const codeBlock = document.querySelector('.code-block');
    const codeLines = [...(codeBlock?.querySelectorAll('[data-raw-line]') ?? [])]
        .map((line) => line.dataset.rawLine);

    if (withoutComments) {
        const codeWithoutComments = codeLines
            .filter((line) => !/^\s*#/.test(line))
            .map((line) => line.replace(/\s+#.*$/, ''));
        codeLines.splice(0, codeLines.length, ...codeWithoutComments);
    }

    try {
        if (!navigator.clipboard?.writeText) throw new Error('Clipboard API indisponible');
        await navigator.clipboard.writeText(codeLines.join('\n'));
        if (copyStatus) copyStatus.textContent = 'Code copié.';
    } catch (error) {
        if (copyStatus) copyStatus.textContent = 'La copie automatique est indisponible dans ce navigateur.';
    }
};

// Projets : un bouton de copie par bloc de code.
document.querySelectorAll('[data-copy-block]').forEach((button) => {
    button.addEventListener('click', async () => {
        const container = button.closest('.project-code');
        const status = container?.querySelector('[data-copy-block-status]');
        const lines = [...(container?.querySelectorAll('[data-raw-line]') ?? [])].map((line) => line.dataset.rawLine);
        try {
            if (!navigator.clipboard?.writeText) throw new Error('Clipboard API indisponible');
            await navigator.clipboard.writeText(lines.join('\n'));
            if (status) status.textContent = 'Code copié.';
        } catch (error) {
            if (status) status.textContent = 'La copie automatique est indisponible dans ce navigateur.';
        }
    });
});

// Projets : bascule Python / R pour toutes les étapes à la fois.
const projectPage = document.querySelector('[data-project]');
if (projectPage) {
    const switches = [...projectPage.querySelectorAll('[data-project-language-switch]')];
    const applyLanguage = (language) => {
        projectPage.dataset.projectLanguage = language;
        switches.forEach((item) => item.setAttribute('aria-pressed', String(item.dataset.projectLanguageSwitch === language)));
        try { localStorage.setItem('dataforum-project-language', language); } catch (error) { /* stockage indisponible */ }
    };
    try {
        const saved = localStorage.getItem('dataforum-project-language');
        if (saved === 'python' || saved === 'r') applyLanguage(saved);
    } catch (error) { /* stockage indisponible */ }
    switches.forEach((item) => item.addEventListener('click', () => applyLanguage(item.dataset.projectLanguageSwitch)));
}

document.querySelector('[data-copy-code]')?.addEventListener('click', () => copyCode(false));
document.querySelector('[data-copy-code-without-comments]')?.addEventListener('click', () => copyCode(true));

const menuButton = document.querySelector('[data-menu-toggle]');
const mobileMenu = document.querySelector('[data-mobile-menu]');
menuButton?.addEventListener('click', () => {
    const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!isOpen));
    menuButton.setAttribute('aria-label', isOpen ? 'Ouvrir le menu' : 'Fermer le menu');
    mobileMenu?.toggleAttribute('hidden', isOpen);
    menuButton.innerHTML = `<i data-lucide="${isOpen ? 'menu' : 'x'}"></i>`;
    renderIcons();
});

const contributionForm = document.querySelector('[data-contribution-form]');
if (contributionForm) {
    const qualityInputs = [...contributionForm.querySelectorAll('[data-quality]')];
    const qualityList = contributionForm.parentElement.querySelector('[data-quality-list]');
    const isComplete = (input) => {
        if (input.type === 'checkbox') return input.checked;
        if (input.tagName === 'SELECT') return input.value !== '';
        return input.value.trim().length >= (input.minLength > 0 ? input.minLength : 1);
    };

    const updateQuality = () => {
        qualityList?.querySelectorAll('[data-checklist-item]').forEach((item) => {
            const key = item.dataset.checklistItem;
            const matchingInputs = qualityInputs.filter((input) => input.dataset.quality === key);
            const complete = key === 'title'
                ? matchingInputs.length > 0
                    && matchingInputs.every(isComplete)
                    && isComplete(contributionForm.querySelector('[data-quality="summary"]'))
                : key === 'language'
                    ? isComplete(contributionForm.querySelector('[data-quality="language"]'))
                        && isComplete(contributionForm.querySelector('[data-quality="libraries"]'))
                    : matchingInputs.length > 0 && matchingInputs.every(isComplete);

            item.classList.toggle('is-complete', complete);
            item.setAttribute('aria-label', `${item.textContent.trim()}${complete ? ', terminé' : ', à compléter'}`);
        });
    };

    qualityInputs.forEach((input) => {
        input.addEventListener('input', updateQuality);
        input.addEventListener('change', updateQuality);
    });
    updateQuality();

    const previewTitle = contributionForm.parentElement.querySelector('[data-preview-title]');
    const previewSummary = contributionForm.parentElement.querySelector('[data-preview-summary]');
    const previewCode = contributionForm.parentElement.querySelector('[data-preview-code]');
    const titleInput = contributionForm.querySelector('[data-duplicate-search]');
    const duplicateResults = contributionForm.querySelector('[data-duplicate-results]');
    let duplicateTimer;
    let duplicateController;

    const updateDuplicateResults = (fiches) => {
        if (!duplicateResults) return;
        duplicateResults.replaceChildren();

        if (fiches.length === 0) {
            duplicateResults.textContent = 'Aucune fiche publiée similaire trouvée.';
            return;
        }

        const heading = document.createElement('p');
        heading.textContent = 'Des fiches proches existent déjà. Vérifiez-les avant de proposer une nouvelle fiche :';
        const list = document.createElement('ul');
        fiches.forEach((fiche) => {
            const item = document.createElement('li');
            const title = document.createElement('a');
            title.href = fiche.url;
            title.textContent = fiche.title;
            const summary = document.createElement('p');
            summary.textContent = fiche.summary;
            const variant = document.createElement('a');
            variant.href = fiche.variant_url;
            variant.className = 'text-link';
            variant.textContent = 'Proposer une variante de cette fiche';
            item.append(title, summary, variant);
            list.append(item);
        });
        duplicateResults.append(heading, list);
    };

    const checkDuplicates = async () => {
        if (!titleInput || !duplicateResults) return;
        const query = titleInput.value.trim();
        duplicateController?.abort();

        if (query.length < 3) {
            duplicateResults.replaceChildren();
            return;
        }

        duplicateResults.textContent = 'Vérification des fiches publiées…';
        duplicateController = new AbortController();
        const url = new URL(contributionForm.dataset.duplicateUrl, window.location.origin);
        url.searchParams.set('q', query);

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: duplicateController.signal,
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || `Vérification refusée (${response.status}).`);
            updateDuplicateResults(data.fiches);
        } catch (error) {
            if (error.name === 'AbortError') return;
            console.error('La vérification des doublons est indisponible.', error);
            duplicateResults.textContent = error.message || 'La vérification est indisponible. Réessayez plus tard.';
        }
    };

    titleInput?.addEventListener('input', () => {
        if (previewTitle) previewTitle.textContent = titleInput.value || 'Le titre apparaîtra ici';
        duplicateController?.abort();
        window.clearTimeout(duplicateTimer);
        duplicateTimer = window.setTimeout(checkDuplicates, 250);
        updateQuality();
    });

    contributionForm.querySelector('[name="summary"]')?.addEventListener('input', (event) => {
        if (previewSummary) previewSummary.textContent = event.currentTarget.value || 'Le résumé apparaîtra ici.';
    });
    contributionForm.querySelector('[data-preview-source="code"]')?.addEventListener('input', (event) => {
        if (previewCode) previewCode.textContent = event.currentTarget.value || 'Le code apparaîtra ici.';
    });
}

const reviewForm = document.querySelector('[data-review-form]');
if (reviewForm) {
    const decision = reviewForm.querySelector('[data-review-decision]');
    const comment = reviewForm.querySelector('[data-review-comment]');
    const checklist = reviewForm.querySelector('[data-review-checklist]');
    const updateCommentRequirement = () => {
        const isPublishing = decision.value === 'valider';
        comment.required = !isPublishing || reviewForm.dataset.reviewReasonRequired === 'true';
        checklist?.toggleAttribute('hidden', !isPublishing);
        checklist?.querySelectorAll('input[type="checkbox"]').forEach((input) => {
            input.required = isPublishing;
        });
    };

    decision.addEventListener('change', updateCommentRequirement);
    updateCommentRequirement();
}

// Raccourcis clavier : T (thème), 1 2 3 (onglets de variantes), C (copier le code).
const shortcutsEnabled = () => {
    try {
        return localStorage.getItem('dataforum-shortcuts') !== 'off';
    } catch {
        return true;
    }
};
const shortcutToggle = document.querySelector('[data-shortcuts-toggle]');
const renderShortcutToggle = () => {
    if (!shortcutToggle) return;
    const enabled = shortcutsEnabled();
    shortcutToggle.setAttribute('aria-pressed', String(enabled));
    shortcutToggle.textContent = enabled ? 'Désactiver les raccourcis' : 'Activer les raccourcis';
};
shortcutToggle?.addEventListener('click', () => {
    try {
        localStorage.setItem('dataforum-shortcuts', shortcutsEnabled() ? 'off' : 'on');
    } catch (error) {
        console.warn('Préférence de raccourcis non enregistrée.', error);
    }
    renderShortcutToggle();
});
renderShortcutToggle();

document.addEventListener('keydown', (event) => {
    if (!shortcutsEnabled()) return;
    if (event.ctrlKey || event.metaKey || event.altKey || event.defaultPrevented) return;
    const target = event.target;
    if (target instanceof HTMLElement && (target.isContentEditable || target.closest('input, textarea, select, [role="dialog"]:not([hidden])'))) return;

    const key = event.key.toLowerCase();
    if (key === 't') {
        document.querySelector('[data-theme-toggle]')?.click();
    } else if (key === 'c') {
        document.querySelector('[data-copy-code]')?.click();
    } else if (['1', '2', '3', '4', '5'].includes(key)) {
        const tab = document.querySelectorAll('.variant-tab')[Number(key) - 1];
        if (tab) {
            event.preventDefault();
            tab.click();
        }
    }
});

document.querySelectorAll('[data-print-page]').forEach((button) => {
    button.addEventListener('click', () => window.print());
});

document.querySelectorAll('[data-copy-text]').forEach((button) => {
    button.addEventListener('click', async () => {
        const status = button.closest('section')?.querySelector('[data-copy-text-status]');
        try {
            await navigator.clipboard.writeText(button.dataset.copyText);
            if (status) status.textContent = 'Checklist copiée.';
        } catch (error) {
            if (status) status.textContent = 'La copie a échoué : sélectionnez le texte après impression.';
        }
    });
});
