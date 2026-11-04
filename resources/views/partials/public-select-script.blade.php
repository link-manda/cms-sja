@once
    <script>
        (function () {
            'use strict';

            var openInstance = null;

            function enhance(root) {
                if (root.dataset.enhanced === 'true') {
                    return;
                }

                var select = root.querySelector('[data-custom-select-native]');
                var trigger = root.querySelector('[data-custom-select-trigger]');
                var panel = root.querySelector('[data-custom-select-panel]');
                var listbox = root.querySelector('[data-custom-select-listbox]');
                var valueEl = root.querySelector('[data-custom-select-value]');

                if (!select || !trigger || !panel || !listbox || !valueEl) {
                    return;
                }

                var label = root.querySelector('[data-custom-select-label]');
                var baseId = select.id || 'custom-select';
                var valueId = baseId + '-value';
                var labelId = label ? (label.id || baseId + '-label') : null;

                valueEl.id = valueId;
                trigger.id = baseId + '-trigger';
                listbox.id = baseId + '-listbox';
                trigger.setAttribute('aria-controls', listbox.id);
                trigger.setAttribute('aria-labelledby', labelId ? labelId + ' ' + valueId : valueId);

                if (label && labelId) {
                    label.id = labelId;
                }

                var items = [];
                var itemEls = [];
                var activeIndex = -1;
                var typeBuffer = '';
                var typeTimer = null;

                function build() {
                    listbox.textContent = '';

                    items = Array.prototype.map.call(select.options, function (option) {
                        return {
                            value: option.value,
                            label: option.textContent.trim(),
                            disabled: option.disabled
                        };
                    });

                    itemEls = items.map(function (item, index) {
                        var option = document.createElement('li');
                        option.id = listbox.id + '-option-' + index;
                        option.className = 'custom-select__option';
                        option.setAttribute('role', 'option');
                        option.setAttribute('aria-selected', 'false');
                        option.title = item.label;

                        if (item.value === '') {
                            option.classList.add('custom-select__option--all');
                        }

                        if (item.disabled) {
                            option.setAttribute('aria-disabled', 'true');
                        }

                        var text = document.createElement('span');
                        text.className = 'custom-select__option-label';
                        text.textContent = item.label;
                        option.appendChild(text);

                        var check = document.createElement('span');
                        check.className = 'material-symbols-outlined custom-select__check';
                        check.setAttribute('aria-hidden', 'true');
                        check.textContent = 'check';
                        option.appendChild(check);

                        option.addEventListener('mousedown', function (event) {
                            event.preventDefault();
                        });

                        option.addEventListener('click', function () {
                            if (!item.disabled) {
                                choose(index);
                            }
                        });

                        listbox.appendChild(option);
                        return option;
                    });
                }

                function selectedIndex() {
                    for (var i = 0; i < items.length; i++) {
                        if (items[i].value === select.value) {
                            return i;
                        }
                    }

                    return -1;
                }

                function sync() {
                    var index = selectedIndex();
                    var item = index > -1 ? items[index] : null;
                    var hasValue = !!item && item.value !== '';

                    valueEl.textContent = item ? item.label : (items[0] ? items[0].label : '');
                    valueEl.classList.toggle('is-placeholder', !hasValue);
                    root.classList.toggle('has-value', hasValue);
                    trigger.title = item ? item.label : '';

                    itemEls.forEach(function (option, optionIndex) {
                        option.classList.toggle('is-selected', optionIndex === index);
                        option.setAttribute('aria-selected', optionIndex === index ? 'true' : 'false');
                    });
                }

                function firstEnabled() {
                    for (var i = 0; i < items.length; i++) {
                        if (!items[i].disabled) {
                            return i;
                        }
                    }

                    return 0;
                }

                function lastEnabled() {
                    for (var i = items.length - 1; i >= 0; i--) {
                        if (!items[i].disabled) {
                            return i;
                        }
                    }

                    return items.length - 1;
                }

                function scrollActiveIntoView() {
                    if (activeIndex < 0 || !itemEls[activeIndex]) {
                        return;
                    }

                    var optionElement = itemEls[activeIndex];
                    var panelRect = panel.getBoundingClientRect();
                    var optionRect = optionElement.getBoundingClientRect();

                    if (optionRect.top < panelRect.top) {
                        panel.scrollTop -= panelRect.top - optionRect.top;
                    } else if (optionRect.bottom > panelRect.bottom) {
                        panel.scrollTop += optionRect.bottom - panelRect.bottom;
                    }
                }

                function setActive(index, shouldScroll) {
                    if (!itemEls.length) {
                        return;
                    }

                    var count = itemEls.length;
                    var next = index;

                    for (var i = 0; i < count; i++) {
                        var candidate = ((next % count) + count) % count;

                        if (!items[candidate].disabled) {
                            next = candidate;
                            break;
                        }

                        next += 1;
                    }

                    if (activeIndex > -1 && itemEls[activeIndex]) {
                        itemEls[activeIndex].classList.remove('is-active');
                    }

                    activeIndex = next;
                    itemEls[activeIndex].classList.add('is-active');
                    trigger.setAttribute('aria-activedescendant', itemEls[activeIndex].id);

                    if (shouldScroll !== false) {
                        scrollActiveIntoView();
                    }
                }

                function open() {
                    if (openInstance && openInstance !== instance) {
                        openInstance.close(false);
                    }

                    panel.hidden = false;
                    root.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');

                    var index = selectedIndex();
                    setActive(index > -1 ? index : 0);
                    openInstance = instance;
                }

                function close(focusTrigger) {
                    panel.hidden = true;
                    root.classList.remove('is-open');
                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.removeAttribute('aria-activedescendant');

                    if (activeIndex > -1 && itemEls[activeIndex]) {
                        itemEls[activeIndex].classList.remove('is-active');
                    }

                    activeIndex = -1;

                    if (openInstance === instance) {
                        openInstance = null;
                    }

                    if (focusTrigger) {
                        trigger.focus();
                    }
                }

                function choose(index) {
                    var item = items[index];

                    if (!item || item.disabled) {
                        return;
                    }

                    if (select.value !== item.value) {
                        select.value = item.value;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }

                    sync();
                    close(true);
                }

                function move(delta) {
                    if (activeIndex < 0) {
                        setActive(selectedIndex() > -1 ? selectedIndex() : firstEnabled());
                        return;
                    }

                    setActive(activeIndex + delta);
                }

                function typeAhead(character) {
                    typeBuffer += character.toLowerCase();

                    if (typeTimer) {
                        window.clearTimeout(typeTimer);
                    }

                    typeTimer = window.setTimeout(function () {
                        typeBuffer = '';
                    }, 600);

                    var start = activeIndex > -1 ? activeIndex + 1 : 0;

                    for (var i = 0; i < items.length; i++) {
                        var index = (start + i) % items.length;
                        var item = items[index];

                        if (!item.disabled && item.label.toLowerCase().indexOf(typeBuffer) === 0) {
                            setActive(index);
                            return;
                        }
                    }
                }

                var instance = {
                    root: root,
                    close: close
                };

                trigger.addEventListener('click', function () {
                    if (panel.hidden) {
                        open();
                    } else {
                        close(true);
                    }
                });

                trigger.addEventListener('keydown', function (event) {
                    var key = event.key;

                    if (panel.hidden) {
                        if (key === 'ArrowDown' || key === 'ArrowUp' || key === 'Enter' || key === ' ') {
                            event.preventDefault();
                            open();

                            if (key === 'ArrowUp') {
                                setActive(lastEnabled());
                            }
                        }

                        return;
                    }

                    if (key === 'ArrowDown') {
                        event.preventDefault();
                        move(1);
                    } else if (key === 'ArrowUp') {
                        event.preventDefault();
                        move(-1);
                    } else if (key === 'Home') {
                        event.preventDefault();
                        setActive(firstEnabled());
                    } else if (key === 'End') {
                        event.preventDefault();
                        setActive(lastEnabled());
                    } else if (key === 'Enter' || key === ' ') {
                        event.preventDefault();

                        if (activeIndex > -1) {
                            choose(activeIndex);
                        }
                    } else if (key === 'Escape') {
                        event.preventDefault();
                        close(true);
                    } else if (key === 'Tab') {
                        close(false);
                    } else if (key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey && /\S/.test(key)) {
                        typeAhead(key);
                    }
                });

                document.addEventListener('click', function (event) {
                    if (!root.contains(event.target)) {
                        close(false);
                    }
                });

                root.addEventListener('focusout', function (event) {
                    if (!root.contains(event.relatedTarget)) {
                        close(false);
                    }
                });

                var form = select.closest('form');

                if (form) {
                    form.addEventListener('reset', function () {
                        window.setTimeout(sync, 0);
                    });
                }

                build();
                sync();

                if (label) {
                    label.removeAttribute('for');
                    label.addEventListener('click', function () {
                        trigger.focus();
                    });
                }

                root.dataset.enhanced = 'true';
                root.classList.add('is-enhanced');
                select.setAttribute('aria-hidden', 'true');
                select.setAttribute('tabindex', '-1');
            }

            function init() {
                document.querySelectorAll('[data-custom-select]').forEach(enhance);
            }

            // Script di-include setelah markup komponen, jadi enhancement bisa langsung
            // dijalankan untuk menghindari flash select native. Listener DOMContentLoaded
            // tetap dipasang sebagai fallback jika posisi include dipindahkan.
            init();

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            }
        })();
    </script>
@endonce
