/* ==========================================================================
    Alpine intialization
========================================================================== */       

import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

/* ==========================================================================
    Update the cart count
========================================================================== */       

window.updateCartCount = function updateCartCount() {
    fetch('/cart/count')
        .then(response => response.json())
        .then(data => {
            document.querySelector('.cart-count').innerText = data.count;
        })
        .catch(error => console.error('Error fetching cart count:', error));
}

document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
});

/* ==========================================================================
    Click on the account icon
========================================================================== */       

const account = document.querySelector('.account-dropdown');
const accountDrop = document.querySelector('.dropdown-content');
account.addEventListener('click' , function (){
    accountDrop.classList.toggle('dropdown-content-clicked');
});

document.addEventListener('click', (event) => {
    const target = event.target;
    if (!(target instanceof Node)) return;

    const clickInAccountDrop = accountDrop.contains(target) || account.contains(target);
    if(!clickInAccountDrop){
        accountDrop.classList.remove('dropdown-content-clicked');
    }
});

/* ==========================================================================
    Notifications
========================================================================== */       

window.addEventListener('load', () => {
const notification = localStorage.getItem('notification');
if (notification) {
    const detail = JSON.parse(notification);
    window.dispatchEvent(new CustomEvent('toast', { detail }));
    localStorage.removeItem('notification');
}
}); 


/* ==========================================================================
    Search Functionality
    Handles input debouncing, API fetching, and DOM result rendering.
========================================================================== */

(function () {
    const INPUT = document.getElementById('search-input');
    const DROPDOWN = document.getElementById('search-suggestions');
    const FORM = document.getElementById('search-form');
    const AUTOCOMPLETE_URL = INPUT.dataset.url;

    let activeIndex = -1;
    let suggestions = [];
    let controller = null;

    function debounce(fn, wait) {
        let t;
        return (...args) => {
            clearTimeout(t);
            t = setTimeout(() => fn(...args), wait);
        };
    }

    function openDropdown() {
        DROPDOWN.style.display = 'block';
        INPUT.setAttribute('aria-expanded', 'true');
    }

    function closeDropdown() {
        DROPDOWN.style.display = 'none';
        INPUT.setAttribute('aria-expanded', 'false');
        activeIndex = -1;
        suggestions = [];
    }

    function renderSuggestions(items) {
        DROPDOWN.innerHTML = '';
        if (!items.length) {
            closeDropdown();
            return;
        }

        items.forEach((it, idx) => {
            const el = document.createElement('div');
            el.setAttribute('role', 'option');
            el.setAttribute('data-index', idx);
            el.className = 'suggestion-item';

            const label = document.createElement('span');
            label.textContent = it.label;

            const meta = document.createElement('small');
            meta.textContent = it.type;

            el.appendChild(label);
            el.appendChild(meta);

            el.addEventListener('mousedown', function (e) {
                e.preventDefault();
                selectSuggestion(idx);
            });

            el.addEventListener('mouseover', function () {
                setActive(idx);
            });

            DROPDOWN.appendChild(el);
        });

        openDropdown();
    }

    function setActive(idx) {
        Array.from(DROPDOWN.children).forEach((c, i) => {
            c.classList.toggle('highlighted', i === idx);
        });
        activeIndex = idx;
    }

    function selectSuggestion(idx) {
        if (idx < 0 || idx >= suggestions.length) return;
        const item = suggestions[idx];

        if (item.url) {
            window.location.href = item.url;
        } else {
            INPUT.value = item.label;
            FORM.submit();
        }
        closeDropdown();
    }

    INPUT.addEventListener('keydown', function (e) {
        if (['ArrowDown', 'ArrowUp', 'Enter', 'Escape'].includes(e.key)) {
            e.preventDefault();
        }

        if (e.key === 'ArrowDown') {
            activeIndex = Math.min(activeIndex + 1, suggestions.length - 1);
            setActive(activeIndex);
        } else if (e.key === 'ArrowUp') {
            activeIndex = Math.max(activeIndex - 1, 0);
            setActive(activeIndex);
        } else if (e.key === 'Enter' && activeIndex >= 0) {
            selectSuggestion(activeIndex);
        } else if (e.key === 'Escape') {
            closeDropdown();
        }else if (e.key === 'Enter' && activeIndex < 0) {
            closeDropdown();
            FORM.submit();
        }
    });

    document.addEventListener('click', function (e) {
        if (!FORM.contains(e.target)) {
            closeDropdown();
        }
    });

    const fetchSuggestions = debounce(async function (query) {
        if (!query || query.length < 2) {
            closeDropdown();
            return;
        }

        if (controller) controller.abort();
        controller = new AbortController();

        try {
            const url = new URL(AUTOCOMPLETE_URL, window.location.origin);
            url.searchParams.set('term', query);

            const res = await fetch(url.toString(), {
                signal: controller.signal,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!res.ok) return;
            const data = await res.json();

            suggestions = Array.isArray(data) ? data : [];
            renderSuggestions(suggestions);
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.error('Autocomplete fetch failed', err);
            }
        }
    }, 250);

    INPUT.addEventListener('input', function (e) {
        fetchSuggestions(e.target.value.trim());
    });

    FORM.addEventListener('submit', function (e) {
        closeDropdown();
    });
})();    
