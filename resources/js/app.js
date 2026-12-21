const menuButton = document.querySelector('#mobile-menu-button');
const sidebar = document.querySelector('#dashboard-sidebar');
const sidebarCloseButton = document.querySelector('[data-sidebar-close]');
const dashboardShell = document.querySelector('.dashboard-shell');

const profileMenu = document.querySelector('[data-profile-menu]');
const notificationMenu = document.querySelector('[data-notification-menu]');

const affectedItemSelect = document.querySelector('[data-ticket-affected-item]');

if (affectedItemSelect) {
    const otherAffectedAsset = document.querySelector('[data-other-affected-asset]');
    const serialNumberOutput = document.querySelector('[data-ticket-serial-number]');
    const equipmentTypeOutput = document.querySelector('[data-ticket-equipment-type]');
    const otherAssetField = otherAffectedAsset?.closest('.employee-ticket-other-asset');

    if (!otherAffectedAsset || !serialNumberOutput || !equipmentTypeOutput || !otherAssetField) {
        throw new Error('IT service ticket equipment details require all related fields.');
    }

    const updateAffectedItemDetails = () => {
        const selectedOption = affectedItemSelect.selectedOptions[0];
        const isOtherItem = selectedOption?.value === 'other';
        const hasSelectedItem = Boolean(selectedOption?.value);

        otherAssetField.hidden = !isOtherItem;
        otherAffectedAsset.required = isOtherItem;
        otherAffectedAsset.disabled = !isOtherItem;
        serialNumberOutput.textContent = selectedOption?.dataset.ticketSerial
            || (hasSelectedItem ? 'Not applicable' : 'Select an assigned item');
        equipmentTypeOutput.textContent = selectedOption?.dataset.ticketEquipmentType
            || (hasSelectedItem ? 'Not specified' : 'Select an assigned item');
    };

    affectedItemSelect.addEventListener('change', updateAffectedItemDetails);
    updateAffectedItemDetails();
}

if (profileMenu) {
    document.addEventListener('click', (event) => {
        if (!profileMenu.contains(event.target)) {
            profileMenu.removeAttribute('open');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            profileMenu.removeAttribute('open');
            profileMenu.querySelector('summary')?.focus();
        }
    });
}

if (notificationMenu) {
    document.addEventListener('click', (event) => {
        if (!notificationMenu.contains(event.target)) {
            notificationMenu.removeAttribute('open');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            notificationMenu.removeAttribute('open');
            notificationMenu.querySelector('summary')?.focus();
        }
    });

    const notificationDetailModal = document.querySelector('#notification-detail-modal');

    if (!notificationDetailModal) {
        throw new Error('Notification details require their dialog.');
    }

    const notificationDetailTitle = notificationDetailModal.querySelector('[data-notification-detail-title]');
    const notificationDetailMessage = notificationDetailModal.querySelector('[data-notification-detail-message]');
    const notificationDetailDate = notificationDetailModal.querySelector('[data-notification-detail-date]');

    if (!notificationDetailTitle || !notificationDetailMessage || !notificationDetailDate) {
        throw new Error('Notification details require all dialog fields.');
    }

    document.querySelectorAll('[data-notification-open]').forEach((button) => {
        button.addEventListener('click', () => {
            notificationDetailTitle.textContent = button.dataset.notificationTitle || 'Notification';
            notificationDetailMessage.textContent = button.dataset.notificationMessage || '';
            notificationDetailDate.textContent = button.dataset.notificationDate || '';
            notificationDetailDate.dateTime = button.dataset.notificationDatetime || '';

            notificationMenu.removeAttribute('open');
            notificationDetailModal.showModal();
        });
    });

    const notificationItems = [...notificationMenu.querySelectorAll('[data-notification-item]')];
    const notificationFilterEmpty = notificationMenu.querySelector('[data-notification-filter-empty]');

    notificationMenu.querySelectorAll('[data-notification-filter]').forEach((filterButton) => {
        filterButton.addEventListener('click', () => {
            const showUnreadOnly = filterButton.dataset.notificationFilter === 'unread';
            let visibleCount = 0;

            notificationMenu.querySelectorAll('[data-notification-filter]').forEach((button) => {
                const isActive = button === filterButton;
                button.classList.toggle('is-active', isActive);
                button.setAttribute('aria-selected', String(isActive));
            });

            notificationItems.forEach((item) => {
                const isVisible = !showUnreadOnly || item.dataset.notificationRead === 'false';
                item.hidden = !isVisible;
                visibleCount += Number(isVisible);
            });

            if (notificationFilterEmpty) {
                notificationFilterEmpty.hidden = !showUnreadOnly || visibleCount > 0 || notificationItems.length === 0;
            }
        });
    });
}

const createTablePagination = (rows, navigation, summary, emptyState, itemLabel, onRender = () => {}) => {
    const requestedPageSize = Number.parseInt(navigation.dataset.pageSize || '5', 10);
    const pageSize = Number.isInteger(requestedPageSize) && requestedPageSize > 0
        ? requestedPageSize
        : 5;
    let currentPage = 1;
    let filteredRows = rows;

    const render = () => {
        const pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));
        currentPage = Math.min(currentPage, pageCount);

        rows.forEach((row) => {
            row.hidden = true;
        });

        const startIndex = (currentPage - 1) * pageSize;
        const pageRows = filteredRows.slice(startIndex, startIndex + pageSize);

        pageRows.forEach((row) => {
            row.hidden = false;
        });

        if (emptyState) {
            emptyState.hidden = filteredRows.length > 0;
        }

        if (summary) {
            summary.textContent = filteredRows.length === 0
                ? `No ${itemLabel} match the selected filters.`
                : `Showing ${startIndex + 1}–${startIndex + pageRows.length} of ${filteredRows.length} ${itemLabel}`;
        }

        const pageNumbers = pageCount <= 7
            ? Array.from({ length: pageCount }, (_, index) => index + 1)
            : currentPage <= 4
                ? [1, 2, 3, 4, 5, '…', pageCount]
                : currentPage >= pageCount - 3
                    ? [1, '…', ...Array.from({ length: 5 }, (_, index) => pageCount - 4 + index)]
                    : [1, '…', currentPage - 1, currentPage, currentPage + 1, '…', pageCount];

        const previousButton = document.createElement('button');
        previousButton.type = 'button';
        previousButton.textContent = 'Previous';
        previousButton.disabled = currentPage === 1;
        previousButton.addEventListener('click', () => {
            currentPage -= 1;
            render();
        });

        const nextButton = document.createElement('button');
        nextButton.type = 'button';
        nextButton.textContent = 'Next';
        nextButton.disabled = currentPage === pageCount;
        nextButton.addEventListener('click', () => {
            currentPage += 1;
            render();
        });

        navigation.replaceChildren(previousButton);

        pageNumbers.forEach((pageNumber) => {
            if (pageNumber === '…') {
                const ellipsis = document.createElement('span');
                ellipsis.setAttribute('aria-hidden', 'true');
                ellipsis.textContent = '…';
                navigation.append(ellipsis);
                return;
            }

            const pageButton = document.createElement('button');
            pageButton.type = 'button';
            pageButton.textContent = String(pageNumber);
            pageButton.setAttribute('aria-label', `Page ${pageNumber}`);

            if (pageNumber === currentPage) {
                pageButton.classList.add('active');
                pageButton.setAttribute('aria-current', 'page');
            } else {
                pageButton.addEventListener('click', () => {
                    currentPage = pageNumber;
                    render();
                });
            }

            navigation.append(pageButton);
        });

        navigation.append(nextButton);
        onRender();
    };

    return {
        update(matchingRows) {
            filteredRows = matchingRows;
            currentPage = 1;
            render();
        },
    };
};

if (menuButton && sidebar) {
    let isMobileViewport = window.innerWidth <= 860;
    menuButton.setAttribute('aria-expanded', String(!isMobileViewport));
    menuButton.setAttribute('aria-label', isMobileViewport ? 'Open navigation' : 'Close navigation');

    const setSidebarOpen = (isOpen, restoreFocus = true) => {
        const isMobile = window.innerWidth <= 860;

        sidebar.classList.toggle('open', isMobile && isOpen);
        dashboardShell?.classList.toggle('sidebar-open', isMobile && isOpen);
        dashboardShell?.classList.toggle('sidebar-collapsed', !isMobile && !isOpen);
        document.body.classList.toggle('sidebar-open', isMobile && isOpen);
        menuButton.setAttribute('aria-expanded', String(isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');

        if (isOpen) {
            sidebar.querySelector('.sidebar-nav a')?.focus();
        } else if (restoreFocus) {
            menuButton.focus();
        }
    };

    menuButton.addEventListener('click', () => {
        const isOpen = window.innerWidth <= 860
            ? sidebar.classList.contains('open')
            : !dashboardShell?.classList.contains('sidebar-collapsed');

        setSidebarOpen(!isOpen, false);
    });

    sidebarCloseButton?.addEventListener('click', () => {
        setSidebarOpen(false);
    });

    document.addEventListener('click', (event) => {
        if (
            window.innerWidth <= 860
            && sidebar.classList.contains('open')
            && !sidebar.contains(event.target)
            && !menuButton.contains(event.target)
        ) {
            setSidebarOpen(false, false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && window.innerWidth <= 860 && sidebar.classList.contains('open')) {
            setSidebarOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        const isMobile = window.innerWidth <= 860;

        if (isMobile !== isMobileViewport) {
            isMobileViewport = isMobile;
            setSidebarOpen(!isMobile, false);
        }
    });
}

document.querySelectorAll('[data-alert-toast]').forEach((alert) => {
    const dismiss = () => {
        alert.classList.add('is-leaving');
    };

    alert.querySelector('[data-dismiss-alert]')?.addEventListener('click', dismiss);
    window.setTimeout(dismiss, 6000);
});

const welcomePagination = document.querySelector('.table-pagination');

if (welcomePagination) {
    const welcomeRows = Array.from(document.querySelectorAll('.table-scroll table tbody tr'));
    const pagination = createTablePagination(welcomeRows, welcomePagination, null, null, 'computers');

    pagination.update(welcomeRows);
}

const welcomeComputerDetails = document.querySelector('[data-welcome-computer-details]');

if (welcomeComputerDetails) {
    const setComputerDetail = (name, value, fallback = 'Not provided') => {
        const detail = welcomeComputerDetails.querySelector(`[data-computer-detail="${name}"]`);

        if (detail) {
            detail.textContent = value || fallback;
        }
    };

    document.querySelectorAll('[data-computer-detail-open]').forEach((button) => {
        button.addEventListener('click', () => {
            const row = button.closest('tr');
            const cellText = (index, selector) => {
                const cell = row.cells[index];
                const text = selector ? cell.querySelector(selector)?.textContent : cell.textContent;

                return text?.trim() ?? '';
            };

            setComputerDetail('name', cellText(0, 'strong'));
            setComputerDetail('asset', cellText(0, 'small'));
            setComputerDetail('user', cellText(1, 'strong'));
            setComputerDetail('contact', cellText(1, 'small'), 'No additional details');
            setComputerDetail('department', cellText(2));
            setComputerDetail('location', cellText(3));
            setComputerDetail('status', cellText(4, '.status'));
            setComputerDetail('check-in', cellText(5));

            welcomeComputerDetails.showModal();
        });
    });

    welcomeComputerDetails.querySelectorAll('[data-computer-details-close]').forEach((button) => {
        button.addEventListener('click', () => welcomeComputerDetails.close());
    });

    welcomeComputerDetails.addEventListener('click', (event) => {
        if (event.target === welcomeComputerDetails) {
            welcomeComputerDetails.close();
        }
    });
}

const userDirectory = document.querySelector('[data-user-directory]');

if (userDirectory) {
    const userRows = Array.from(userDirectory.querySelectorAll('[data-user-row]'));
    const searchInput = userDirectory.querySelector('[data-user-search]');
    const roleFilter = userDirectory.querySelector('[data-user-role]');
    const emptyState = userDirectory.querySelector('[data-user-empty]');
    const summary = userDirectory.querySelector('[data-user-summary]');
    const userSelectionCheckboxes = Array.from(userDirectory.querySelectorAll('[data-user-select]'));
    const selectAllUsers = userDirectory.querySelector('[data-user-select-all]');
    const selectionToggle = userDirectory.querySelector('[data-user-selection-toggle]');
    const selectionActions = userDirectory.querySelector('[data-user-selection-actions]');
    const selectionColumnCells = Array.from(userDirectory.querySelectorAll('.user-select-column'));
    const selectedUserCount = userDirectory.querySelector('[data-user-selected-count]');
    const bulkArchiveForm = userDirectory.querySelector('#bulk-archive-users-form');
    const bulkArchiveButton = userDirectory.querySelector('[data-user-bulk-archive]');

    if (!selectAllUsers || !selectionToggle || !selectionActions || selectionColumnCells.length === 0
        || !selectedUserCount || !bulkArchiveForm || !bulkArchiveButton) {
        throw new Error('Bulk user selection is missing a required control.');
    }

    const setSelectionMode = (enabled) => {
        selectionToggle.textContent = enabled ? 'Cancel selection' : 'Select users';
        selectionToggle.setAttribute('aria-pressed', String(enabled));
        selectionActions.hidden = !enabled;
        selectionColumnCells.forEach((cell) => {
            cell.hidden = !enabled;
        });

        if (!enabled) {
            userSelectionCheckboxes.forEach((checkbox) => {
                checkbox.checked = false;
            });
            selectAllUsers.checked = false;
            selectAllUsers.indeterminate = false;
        }

        updateBulkSelection();
    };

    const updateBulkSelection = () => {
        const visibleCheckboxes = userSelectionCheckboxes.filter((checkbox) => (
            !checkbox.disabled && !checkbox.closest('[data-user-row]').hidden
        ));
        const selectedCheckboxes = userSelectionCheckboxes.filter((checkbox) => checkbox.checked);
        const areVisibleUsersSelected = visibleCheckboxes.length > 0
            && visibleCheckboxes.every((checkbox) => checkbox.checked);
        const isAnyVisibleUserSelected = visibleCheckboxes.some((checkbox) => checkbox.checked);

        selectAllUsers.checked = areVisibleUsersSelected;
        selectAllUsers.indeterminate = isAnyVisibleUserSelected && !areVisibleUsersSelected;
        selectedUserCount.textContent = `${selectedCheckboxes.length} selected`;
        bulkArchiveButton.disabled = selectedCheckboxes.length === 0;
        bulkArchiveForm.dataset.deleteName = selectedCheckboxes.length === 1
            ? '1 selected user'
            : `${selectedCheckboxes.length} selected users`;
    };

    selectionToggle.addEventListener('click', () => {
        setSelectionMode(selectionActions.hidden);
    });

    const pagination = createTablePagination(
        userRows,
        userDirectory.querySelector('.user-pagination'),
        summary,
        emptyState,
        'users',
        updateBulkSelection,
    );
    const tabs = Array.from(userDirectory.querySelectorAll('[data-user-tab]'));
    let activeTab = 'all';
    let filteredUsers = userRows;

    const filterUsers = () => {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const role = roleFilter.value;

        filteredUsers = userRows.filter((row) => {
            const matchesSearch = row.textContent.toLowerCase().includes(searchTerm);
            const matchesRole = !role || row.dataset.userRole === role;
            const matchesTab = activeTab === 'all'
                || (activeTab === 'active' && row.dataset.userStatus === 'active')
                || (activeTab === 'administrator' && row.dataset.userRole === 'Administrator')
                || (activeTab === 'employee' && row.dataset.userRole === 'Employee');

            return matchesSearch && matchesRole && matchesTab;
        });

        pagination.update(filteredUsers);
    };

    selectAllUsers.addEventListener('change', () => {
        userSelectionCheckboxes.forEach((checkbox) => {
            if (!checkbox.disabled && !checkbox.closest('[data-user-row]').hidden) {
                checkbox.checked = selectAllUsers.checked;
            }
        });

        updateBulkSelection();
    });

    userSelectionCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', updateBulkSelection);
    });

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activeTab = tab.dataset.userTab;

            tabs.forEach((item) => {
                const isActive = item === tab;
                item.classList.toggle('active', isActive);
                item.setAttribute('aria-selected', String(isActive));
            });

            filterUsers();
        });
    });

    searchInput.addEventListener('input', filterUsers);
    roleFilter.addEventListener('change', filterUsers);
    setSelectionMode(false);
    filterUsers();

    document.querySelector('[data-export-users]').addEventListener('click', () => {
        const rows = [
            Array.from(userDirectory.querySelectorAll('thead th'), (cell) => cell.textContent.trim()).slice(1, -1),
            ...filteredUsers.map((row) => Array.from(row.cells, (cell) => cell.textContent.trim().replace(/\s+/g, ' ')).slice(1, -1)),
        ];
        const csv = rows
            .map((row) => row.map((value) => `"${value.replace(/"/g, '""')}"`).join(','))
            .join('\r\n');
        const downloadUrl = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
        const downloadLink = document.createElement('a');

        downloadLink.href = downloadUrl;
        downloadLink.download = 'workspace-users.csv';
        downloadLink.click();
        window.setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
    });

    const userDetailsModal = document.querySelector('#user-details-modal');
    const userPasswordModal = document.querySelector('#user-password-modal');
    const userPasswordForm = userPasswordModal?.querySelector('form');
    const changePasswordButton = userDetailsModal?.querySelector('[data-user-edit-password]');
    const requestedPasswordUserId = new URLSearchParams(window.location.search).get('password_user');

    const openUserPasswordModal = (passwordUrlValue) => {
        if (!userPasswordModal || !userPasswordForm || !passwordUrlValue) {
            return;
        }

        const passwordUrl = new URL(passwordUrlValue, window.location.origin);
        const passwordUserId = passwordUrl.searchParams.get('password_user');
        const pageUrl = new URL(window.location.href);

        userPasswordForm.action = passwordUrl.toString();
        userPasswordForm.reset();

        if (passwordUserId) {
            pageUrl.searchParams.set('password_user', passwordUserId);
            window.history.replaceState({}, '', pageUrl);
        }

        userDetailsModal?.close();
        userPasswordModal.showModal();
        userPasswordForm.querySelector('input[name="password"]')?.focus();
    };

    if (requestedPasswordUserId && userPasswordForm) {
        const userViewButton = userRows
            .flatMap((row) => Array.from(row.querySelectorAll('[data-user-view]')))
            .find((button) => new URL(button.dataset.userPasswordUrl, window.location.origin)
                .searchParams.get('password_user') === requestedPasswordUserId);

        if (userViewButton) {
            userPasswordForm.action = new URL(userViewButton.dataset.userPasswordUrl, window.location.origin).toString();
        }
    }

    changePasswordButton?.addEventListener('click', () => {
        openUserPasswordModal(changePasswordButton.dataset.userEditPassword);
    });

    userRows.forEach((row) => {
        row.querySelector('[data-user-view]')?.addEventListener('click', () => {
            if (changePasswordButton) {
                changePasswordButton.dataset.userEditPassword = row.querySelector('[data-user-view]')?.dataset.userPasswordUrl;
            }

            const details = {
                name: row.dataset.userName,
                'employee-number': row.dataset.userEmployeeNumber,
                role: row.dataset.userRole,
                'created-at': row.dataset.userCreatedAt,
            };

            Object.entries(details).forEach(([field, value]) => {
                const detail = userDetailsModal?.querySelector(`[data-user-detail="${field}"]`);

                if (detail) {
                    detail.textContent = value || '—';
                }
            });

            userDetailsModal?.showModal();
        });
    });

}

const archiveDirectory = document.querySelector('[data-archive-directory]');

if (archiveDirectory) {
    const tabs = Array.from(archiveDirectory.querySelectorAll('[data-archive-tab]'));
    const panels = Array.from(archiveDirectory.querySelectorAll('[data-archive-panel]'));
    const searchInput = archiveDirectory.querySelector('[data-archive-search]');
    const summary = archiveDirectory.querySelector('[data-archive-summary]');

    if (tabs.length === 0 || panels.length === 0 || !searchInput || !summary) {
        throw new Error('The archive directory is missing a required control.');
    }

    const updateArchiveRows = () => {
        const activePanel = panels.find((panel) => !panel.hidden);

        if (!activePanel) {
            throw new Error('The archive directory has no active record panel.');
        }

        const searchTerm = searchInput.value.trim().toLowerCase();
        const rows = Array.from(activePanel.querySelectorAll('[data-archive-row]'));
        const visibleRows = rows.filter((row) => {
            const matchesSearch = row.textContent.toLowerCase().includes(searchTerm);
            row.hidden = !matchesSearch;

            return matchesSearch;
        });
        const noResults = activePanel.querySelector('[data-archive-no-results]');

        if (noResults) {
            noResults.hidden = rows.length === 0 || visibleRows.length > 0;
        }

        summary.textContent = `Showing ${visibleRows.length} of ${rows.length} ${activePanel.dataset.archiveLabel}`;
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const activeCategory = tab.dataset.archiveTab;

            tabs.forEach((item) => {
                const isActive = item === tab;
                item.classList.toggle('active', isActive);
                item.setAttribute('aria-selected', String(isActive));
            });

            panels.forEach((panel) => {
                panel.hidden = panel.dataset.archivePanel !== activeCategory;
            });

            updateArchiveRows();
        });
    });

    searchInput.addEventListener('input', updateArchiveRows);
    updateArchiveRows();
}

const computerDirectory = document.querySelector('[data-computer-directory]');

if (computerDirectory) {
    const computerRows = Array.from(computerDirectory.querySelectorAll('[data-computer-row]'));
    const searchInput = computerDirectory.querySelector('[data-computer-search]');
    const departmentFilter = computerDirectory.querySelector('[data-computer-department]');
    const statusFilter = computerDirectory.querySelector('[data-computer-status-filter]');
    const emptyState = computerDirectory.querySelector('[data-computer-empty]');
    const summary = computerDirectory.querySelector('[data-computer-summary]');
    const pagination = createTablePagination(
        computerRows,
        computerDirectory.querySelector('.computer-pagination'),
        summary,
        emptyState,
        'IT assets',
    );
    const tabs = Array.from(computerDirectory.querySelectorAll('[data-computer-tab]'));
    let activeTab = 'all';
    let filteredComputers = computerRows;

    const filterComputers = () => {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const department = departmentFilter.value;
        const status = statusFilter.value;

        filteredComputers = computerRows.filter((row) => {
            const matchesSearch = row.textContent.toLowerCase().includes(searchTerm);
            const matchesDepartment = !department || row.dataset.computerDepartment === department;
            const matchesStatus = !status || row.dataset.computerStatus === status;
            const matchesTab = activeTab === 'all' || row.dataset.computerStatus === activeTab;

            return matchesSearch && matchesDepartment && matchesStatus && matchesTab;
        });

        pagination.update(filteredComputers);
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activeTab = tab.dataset.computerTab;

            tabs.forEach((item) => {
                const isActive = item === tab;
                item.classList.toggle('active', isActive);
                item.setAttribute('aria-selected', String(isActive));
            });

            filterComputers();
        });
    });

    searchInput.addEventListener('input', filterComputers);
    departmentFilter.addEventListener('change', filterComputers);
    statusFilter.addEventListener('change', filterComputers);
    filterComputers();

    document.querySelector('[data-export-computers]').addEventListener('click', () => {
        const headers = Array.from(computerDirectory.querySelectorAll('thead th'))
            .map((cell) => cell.textContent.trim());
        const rows = [
            headers,
            ...filteredComputers.map((row) => Array.from(row.cells)
                .map((cell) => cell.textContent.trim().replace(/\s+/g, ' '))),
        ];
        const csv = rows
            .map((row) => row.map((value) => `"${value.replace(/"/g, '""')}"`).join(','))
            .join('\r\n');
        const downloadUrl = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
        const downloadLink = document.createElement('a');

        downloadLink.href = downloadUrl;
        downloadLink.download = 'computer-inventory.csv';
        downloadLink.click();
        window.setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
    });
}

const employeeNumberInput = document.querySelector('[data-employee-number]');

const computerDetailsModal = document.querySelector('[data-computer-details-modal]');

if (computerDirectory && computerDetailsModal) {
    const computerDetailFields = {
        name: 'computerName',
        'device-type': 'computerDeviceType',
        'asset-id': 'computerAssetId',
        'serial-number': 'computerSerialNumber',
        manufacturer: 'computerManufacturer',
        model: 'computerModel',
        processor: 'computerProcessor',
        memory: 'computerMemory',
        storage: 'computerStorage',
        'storage-type': 'computerStorageType',
        'storage-capacity': 'computerStorageCapacity',
        'operating-system': 'computerOperatingSystem',
        'screen-size': 'computerScreenSize',
        graphics: 'computerGraphics',
        'monitor-asset-id': 'computerMonitorAssetId',
        'monitor-serial-number': 'computerMonitorSerialNumber',
        'monitor-manufacturer': 'computerMonitorManufacturer',
        'monitor-model': 'computerMonitorModel',
        'monitor-screen-size': 'computerMonitorScreenSize',
        'monitor-resolution': 'computerMonitorResolution',
        peripherals: 'computerPeripherals',
        location: 'computerLocation',
        user: 'computerUser',
        'user-email': 'computerUserEmail',
        status: 'computerStatus',
        'assigned-at': 'computerAssignedAt',
        warranty: 'computerWarranty',
    };

    computerDirectory.querySelectorAll('[data-computer-view]').forEach((button) => {
        button.addEventListener('click', () => {
            const row = button.closest('[data-computer-row]');

            Object.entries(computerDetailFields).forEach(([field, dataKey]) => {
                const detail = computerDetailsModal.querySelector(`[data-computer-detail="${field}"]`);

                if (detail) {
                    detail.textContent = row.dataset[dataKey] || 'Not provided';
                }
            });

            computerDetailsModal.showModal();
        });
    });

}

const computerRegistrationForm = document.querySelector('.computer-modal-form');

if (computerRegistrationForm) {
    const deviceTypeSelect = computerRegistrationForm.querySelector('[data-computer-device-type]');
    const deviceSections = Array.from(computerRegistrationForm.querySelectorAll('[data-device-section]'));
    const statusSelect = computerRegistrationForm.querySelector('[data-computer-status]');
    const assignedUserSelect = computerRegistrationForm.querySelector('[data-computer-user]');
    const assignedDateInput = computerRegistrationForm.querySelector('[data-computer-assigned-date]');
    const employeeSearch = computerRegistrationForm.querySelector('[data-computer-employee-search]');
    const peripheralList = computerRegistrationForm.querySelector('[data-computer-peripheral-list]');
    const addPeripheralButton = computerRegistrationForm.querySelector('[data-add-peripheral]');
    const wizardSteps = Array.from(computerRegistrationForm.querySelectorAll('[data-computer-wizard-step]'));
    const progressSteps = Array.from(computerRegistrationForm.querySelectorAll('[data-computer-progress-step]'));
    const wizardBackButton = computerRegistrationForm.querySelector('[data-computer-wizard-back]');
    const wizardNextButton = computerRegistrationForm.querySelector('[data-computer-wizard-next]');
    const wizardSaveButton = computerRegistrationForm.querySelector('[data-computer-wizard-save]');
    let currentWizardStep = 0;

    const updateAssignmentRequirements = () => {
        const isAssigned = statusSelect?.value === 'assigned';

        if (assignedUserSelect) {
            assignedUserSelect.required = isAssigned;
            if (!isAssigned) {
                assignedUserSelect.value = '';
            }
        }

        if (assignedDateInput) {
            assignedDateInput.required = isAssigned;
            if (!isAssigned) {
                assignedDateInput.value = '';
            }
        }
    };

    const updateDeviceSections = () => {
        const selectedType = deviceTypeSelect?.value || '';

        deviceSections.forEach((section) => {
            const isVisible = section.dataset.deviceSection === 'shared'
                ? Boolean(selectedType)
                : section.dataset.deviceSection === selectedType;

            section.hidden = !isVisible;
            if (section instanceof HTMLFieldSetElement) {
                section.disabled = !isVisible;
            }
            section.querySelectorAll('input, select, textarea, button').forEach((field) => {
                field.disabled = !isVisible;
            });
        });

        updateAssignmentRequirements();
    };

    const showWizardStep = (stepIndex) => {
        currentWizardStep = Math.max(0, Math.min(wizardSteps.length - 1, stepIndex));

        wizardSteps.forEach((step, index) => {
            step.hidden = index !== currentWizardStep;
        });
        progressSteps.forEach((step, index) => {
            step.classList.toggle('active', index === currentWizardStep);
            step.classList.toggle('complete', index < currentWizardStep);
        });

        wizardBackButton.hidden = currentWizardStep === 0;
        wizardNextButton.hidden = currentWizardStep === wizardSteps.length - 1;
        wizardSaveButton.hidden = currentWizardStep !== wizardSteps.length - 1;
    };

    const validateWizardStep = () => {
        const fields = Array.from(wizardSteps[currentWizardStep].querySelectorAll('input, select, textarea'));
        const invalidField = fields.find((field) => !field.disabled && !field.checkValidity());

        if (invalidField) {
            invalidField.reportValidity();
            return false;
        }

        return true;
    };

    const filterEmployees = () => {
        const query = employeeSearch?.value.trim().toLocaleLowerCase() || '';

        assignedUserSelect?.querySelectorAll('option').forEach((option, index) => {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            const matches = `${option.textContent} ${option.value}`.toLocaleLowerCase().includes(query);
            option.hidden = Boolean(query && !matches && !option.selected);
        });
    };

    deviceTypeSelect?.addEventListener('change', updateDeviceSections);
    statusSelect?.addEventListener('change', updateAssignmentRequirements);
    wizardNextButton?.addEventListener('click', () => {
        if (validateWizardStep()) {
            showWizardStep(currentWizardStep + 1);
        }
    });
    wizardBackButton?.addEventListener('click', () => {
        showWizardStep(currentWizardStep - 1);
    });
    employeeSearch?.addEventListener('input', filterEmployees);
    assignedUserSelect?.addEventListener('change', () => {
        const selectedOption = assignedUserSelect.selectedOptions[0];
        if (selectedOption?.value) {
            employeeSearch.value = selectedOption.textContent.trim();
        }
        filterEmployees();
    });

    const updatePeripheralButton = () => {
        if (addPeripheralButton) {
            addPeripheralButton.disabled = (peripheralList?.querySelectorAll('.computer-peripheral-row').length || 0) >= 20;
        }
    };

    addPeripheralButton?.addEventListener('click', () => {
        if (!peripheralList || peripheralList.querySelectorAll('.computer-peripheral-row').length >= 20) {
            return;
        }

        const row = document.createElement('div');
        row.className = 'computer-peripheral-row';

        const label = document.createElement('label');
        label.className = 'app-modal-field';

        const labelText = document.createElement('span');
        labelText.textContent = 'Peripheral name or model *';

        const input = document.createElement('input');
        input.name = 'peripherals[]';
        input.type = 'text';
        input.maxLength = 120;
        input.required = true;

        const removeButton = document.createElement('button');
        removeButton.className = 'computer-peripheral-remove';
        removeButton.type = 'button';
        removeButton.dataset.removePeripheral = '';
        removeButton.setAttribute('aria-label', 'Remove peripheral');
        removeButton.textContent = 'Remove';

        label.append(labelText, input);
        row.append(label, removeButton);
        peripheralList.append(row);
        updatePeripheralButton();
        input.focus();
    });

    peripheralList?.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-peripheral]');
        if (!removeButton) {
            return;
        }

        removeButton.closest('.computer-peripheral-row')?.remove();
        updatePeripheralButton();
    });

    filterEmployees();
    updateDeviceSections();
    updatePeripheralButton();
    showWizardStep(Number(computerRegistrationForm.dataset.computerInitialStep || 0));
}

employeeNumberInput?.addEventListener('input', () => {
    employeeNumberInput.value = employeeNumberInput.value.replace(/\D/g, '').slice(0, 6);
});

document.querySelectorAll('[data-modal-open]').forEach((openButton) => {
    const modal = document.getElementById(openButton.dataset.modalOpen);

    if (!modal) {
        throw new Error(`Modal "${openButton.dataset.modalOpen}" was not found.`);
    }

    openButton.addEventListener('click', () => {
        modal.showModal();
        modal.querySelector('input, select, textarea')?.focus();
    });
});

document.querySelectorAll('[data-open-on-load="true"]').forEach((modal) => modal.showModal());

const deleteConfirmationModal = document.querySelector('[data-delete-confirmation-modal]');
const deleteConfirmationForm = deleteConfirmationModal?.querySelector('[data-confirm-delete-form]');
const deleteConfirmationAction = deleteConfirmationModal?.querySelector('[data-delete-confirmation-action]');
const deleteConfirmationName = deleteConfirmationModal?.querySelector('[data-delete-confirmation-name]');
const deleteConfirmationMessage = deleteConfirmationModal?.querySelector('[data-delete-confirmation-description]');
const deleteConfirmationSubmit = deleteConfirmationModal?.querySelector('[data-delete-confirmation-submit]');
const deleteConfirmationPayload = deleteConfirmationForm?.querySelector('[data-delete-confirmation-payload]');

document.querySelectorAll('form[data-delete-confirmation]').forEach((deleteForm) => {
    deleteForm.addEventListener('submit', (event) => {
        if (!deleteConfirmationModal || !deleteConfirmationForm || !deleteConfirmationName) {
            return;
        }

        event.preventDefault();
        deleteConfirmationForm.action = deleteForm.action;
        const action = deleteForm.dataset.deleteAction || 'Delete';
        if (deleteConfirmationAction) {
            deleteConfirmationAction.textContent = action;
        }
        deleteConfirmationName.textContent = deleteForm.dataset.deleteName || 'this item';
        if (deleteConfirmationSubmit) {
            deleteConfirmationSubmit.textContent = action;
        }
        if (deleteConfirmationMessage) {
            deleteConfirmationMessage.textContent = deleteForm.dataset.deleteMessage
                || 'Are you sure you want to delete this item? This action cannot be undone.';
        }

        if (deleteForm.hasAttribute('data-delete-carry-fields')) {
            if (!deleteConfirmationPayload) {
                throw new Error('Bulk delete confirmation is missing its payload container.');
            }

            deleteConfirmationPayload.replaceChildren();
            new FormData(deleteForm).forEach((value, name) => {
                if (name === '_token' || name === '_method') {
                    return;
                }

                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = name;
                hiddenInput.value = String(value);
                deleteConfirmationPayload.append(hiddenInput);
            });
        }

        deleteConfirmationModal.showModal();
    });
});

document.querySelectorAll('[data-reusable-modal]').forEach((modal) => {
    const form = modal.querySelector('[data-modal-form]');

    modal.querySelectorAll('[data-modal-close]').forEach((button) => {
        button.addEventListener('click', () => modal.close());
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.close();
        }
    });

    if (!form) {
        return;
    }

    const feedback = modal.querySelector('[data-modal-feedback]');

    if (!feedback) {
        throw new Error('Reusable modal forms must include a feedback element.');
    }

    modal.addEventListener('close', () => {
        form.reset();
        feedback.hidden = true;
        feedback.textContent = '';
    });

    form.addEventListener('submit', (event) => {
        if (form.hasAttribute('data-server-submit')) {
            return;
        }

        event.preventDefault();
        feedback.textContent = form.dataset.saveMessage;
        feedback.hidden = false;
    });
});

const userModal = document.querySelector('#user-modal');
const userCredentialPreview = userModal?.querySelector('[data-user-credential-preview]');

if (userModal && userCredentialPreview) {
    const form = userCredentialPreview.closest('form');
    const employeeNumber = form?.querySelector('[data-employee-number]');
    const passwordInput = form?.querySelector('[data-user-password]');
    const roleInput = form?.querySelector('[name="role"]');
    const passwordToggle = form?.querySelector('[data-toggle-user-password]');
    const employeeNumberPreview = userCredentialPreview.querySelector('[data-credential-employee-id]');
    const passwordPreview = userCredentialPreview.querySelector('[data-credential-password]');
    const rolePreview = userCredentialPreview.querySelector('[data-credential-role]');

    if (
        !form
        || !employeeNumber
        || !passwordInput
        || !roleInput
        || !passwordToggle
        || !employeeNumberPreview
        || !passwordPreview
        || !rolePreview
    ) {
        throw new Error('The user credential preview is missing a required form field.');
    }

    const updateCredentialPreview = () => {
        employeeNumberPreview.textContent = employeeNumber.value.trim() || 'Enter employee number';
        passwordPreview.textContent = passwordInput.value
            ? passwordToggle.getAttribute('aria-pressed') === 'true'
                ? passwordInput.value
                : 'Entered (hidden)'
            : 'Not entered yet';
        rolePreview.textContent = roleInput.selectedOptions[0]?.textContent.trim() || 'Choose a role';
    };

    employeeNumber.addEventListener('input', updateCredentialPreview);
    passwordInput.addEventListener('input', updateCredentialPreview);
    roleInput.addEventListener('change', updateCredentialPreview);

    passwordToggle.addEventListener('click', () => {
        const isVisible = passwordToggle.getAttribute('aria-pressed') === 'true';
        passwordInput.type = isVisible ? 'password' : 'text';
        passwordToggle.setAttribute('aria-pressed', String(!isVisible));
        passwordToggle.setAttribute('aria-label', `${isVisible ? 'Show' : 'Hide'} temporary password`);
        passwordToggle.textContent = isVisible ? 'Show' : 'Hide';
        updateCredentialPreview();
    });

    userModal.addEventListener('close', () => {
        passwordInput.type = 'password';
        passwordToggle.setAttribute('aria-pressed', 'false');
        passwordToggle.setAttribute('aria-label', 'Show temporary password');
        passwordToggle.textContent = 'Show';
        updateCredentialPreview();
    });

    updateCredentialPreview();
}

const employeeRequestModal = document.querySelector('#employee-request-view-modal');

if (employeeRequestModal) {
    const detailFields = {
        number: 'requestNumber',
        issue: 'requestIssue',
        asset: 'requestAsset',
        category: 'requestCategory',
        priority: 'requestPriority',
        'assigned-to': 'requestAssignedTo',
        description: 'requestDescription',
        attachment: 'requestAttachment',
        date: 'requestDate',
    };
    const statusLabels = {
        open: 'Pending',
        progress: 'In progress',
        resolved: 'Resolved',
    };
    const statusClasses = {
        open: 'request-open',
        progress: 'request-progress',
        resolved: 'request-resolved',
    };
    const detailElements = Object.fromEntries(
        Object.keys(detailFields).map((field) => [
            field,
            employeeRequestModal.querySelector(`[data-employee-request-detail="${field}"]`),
        ]),
    );
    const statusElement = employeeRequestModal.querySelector('[data-employee-request-detail="status"]');
    const statusLabel = employeeRequestModal.querySelector('[data-employee-request-detail="status-label"]');

    if (Object.values(detailElements).some((element) => !element) || !statusElement || !statusLabel) {
        throw new Error('Employee request details require all dialog fields.');
    }

    document.querySelectorAll('[data-employee-request-view]').forEach((viewButton) => {
        viewButton.addEventListener('click', () => {
            Object.entries(detailFields).forEach(([field, dataKey]) => {
                detailElements[field].textContent = viewButton.dataset[dataKey] || 'Not provided';
            });

            const status = viewButton.dataset.requestStatus;
            statusElement.className = `request-badge employee-request-modal-status ${statusClasses[status] || ''}`;
            statusLabel.textContent = statusLabels[status] || 'Status unavailable';
            employeeRequestModal.showModal();
        });
    });
}

const softwareCatalog = document.querySelector('[data-software-catalog]');

if (softwareCatalog) {
    const softwareRows = Array.from(softwareCatalog.querySelectorAll('[data-software-row]'));
    const searchInput = softwareCatalog.querySelector('[data-software-search]');
    const publisherFilter = softwareCatalog.querySelector('[data-software-publisher]');
    const licenseTypeFilter = softwareCatalog.querySelector('[data-software-license-type]');
    const statusFilter = softwareCatalog.querySelector('[data-software-status]');
    const emptyState = softwareCatalog.querySelector('[data-software-empty]');
    const summary = softwareCatalog.querySelector('[data-software-summary]');
    const pagination = createTablePagination(
        softwareRows,
        softwareCatalog.querySelector('.software-pagination'),
        summary,
        emptyState,
        'software titles',
    );
    const tabs = Array.from(softwareCatalog.querySelectorAll('[data-software-tab]'));
    let activeTab = 'all';
    let filteredSoftware = softwareRows;

    const filterSoftware = () => {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const publisher = publisherFilter.value;
        const licenseType = licenseTypeFilter.value;
        const status = statusFilter?.value ?? '';

        filteredSoftware = softwareRows.filter((row) => {
            const matchesSearch = row.textContent.toLowerCase().includes(searchTerm);
            const matchesPublisher = !publisher || row.dataset.softwarePublisher === publisher;
            const matchesLicenseType = !licenseType || row.dataset.softwareLicenseType === licenseType;
            const matchesStatus = !status || row.dataset.softwareStatus === status;
            const matchesTab = activeTab === 'all'
                || row.dataset.softwareCategory === activeTab
                || (activeTab === 'expiring' && row.dataset.softwareExpiring === 'true');

            return matchesSearch && matchesPublisher && matchesLicenseType && matchesStatus && matchesTab;
        });

        pagination.update(filteredSoftware);
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activeTab = tab.dataset.softwareTab;

            tabs.forEach((item) => {
                const isActive = item === tab;
                item.classList.toggle('active', isActive);
                item.setAttribute('aria-selected', String(isActive));
            });

            filterSoftware();
        });
    });

    searchInput.addEventListener('input', filterSoftware);
    publisherFilter.addEventListener('change', filterSoftware);
    licenseTypeFilter.addEventListener('change', filterSoftware);
    statusFilter?.addEventListener('change', filterSoftware);
    filterSoftware();

    document.querySelector('[data-export-software]').addEventListener('click', () => {
        const rows = [
            Array.from(softwareCatalog.querySelectorAll('thead th'), (cell) => cell.textContent.trim()).slice(0, -1),
            ...filteredSoftware.map((row) => Array.from(row.cells, (cell) => cell.textContent.trim().replace(/\s+/g, ' ')).slice(0, -1)),
        ];
        const csv = rows
            .map((row) => row.map((value) => `"${value.replace(/"/g, '""')}"`).join(','))
            .join('\r\n');
        const downloadUrl = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
        const downloadLink = document.createElement('a');

        downloadLink.href = downloadUrl;
        downloadLink.download = 'software-inventory.csv';
        downloadLink.click();
        window.setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
    });

    const softwareDetailsModal = document.querySelector('[data-software-details-modal]');
    const softwareDetailFields = {
        name: 'softwareName',
        version: 'softwareVersion',
        category: 'softwareCategoryName',
        computer: 'softwareComputer',
        publisher: 'softwarePublisher',
        'license-type': 'softwareLicenseType',
        'license-count': 'softwareLicenseCount',
        'seats-used': 'softwareSeatsUsed',
        renewal: 'softwareRenewal',
        available: 'softwareAvailable',
        'product-key': 'softwareProductKey',
        activation: 'softwareActivation',
        duration: 'softwareDuration',
    };

    softwareRows.forEach((row) => {
        row.querySelector('[data-software-view]')?.addEventListener('click', () => {
            Object.entries(softwareDetailFields).forEach(([field, dataKey]) => {
                const detail = softwareDetailsModal?.querySelector(`[data-software-detail="${field}"]`);

                if (detail) {
                    detail.textContent = row.dataset[dataKey] || 'Not provided';
                }
            });

            const statusDetail = softwareDetailsModal?.querySelector('[data-software-detail="status"]');

            if (statusDetail) {
                statusDetail.textContent = row.dataset.softwareStatus || 'Not provided';
            }

            const assignmentsBody = softwareDetailsModal?.querySelector('[data-software-detail-assignments]');
            if (assignmentsBody) {
                let assignments = [];
                try {
                    assignments = JSON.parse(row.dataset.softwareAssignments || '[]');
                } catch {
                    assignments = [];
                }
                assignmentsBody.replaceChildren();
                if (assignments.length === 0) {
                    const rowElement = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = 7;
                    cell.textContent = 'No seat assignments.';
                    rowElement.append(cell);
                    assignmentsBody.append(rowElement);
                } else {
                    assignments.forEach((assignment) => {
                        const rowElement = document.createElement('tr');
                        [
                            assignment.seat,
                            assignment.employee,
                            assignment.email,
                            assignment.license_email,
                            assignment.has_password ? '••••••••' : '—',
                            assignment.status,
                        ].forEach((value) => {
                            const cell = document.createElement('td');
                            cell.textContent = value ?? '';
                            rowElement.append(cell);
                        });
                        const actionCell = document.createElement('td');
                        if (assignment.status === 'Assigned' && assignment.release_url) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = assignment.release_url;
                            const csrf = document.createElement('input');
                            csrf.type = 'hidden';
                            csrf.name = '_token';
                            csrf.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
                            form.append(csrf);
                            const button = document.createElement('button');
                            button.type = 'submit';
                            button.className = 'software-icon-button';
                            button.textContent = 'Release';
                            form.append(button);
                            actionCell.append(form);
                        } else {
                            actionCell.textContent = '—';
                        }
                        rowElement.append(actionCell);
                        assignmentsBody.append(rowElement);
                    });
                }
            }

            const accountsBody = softwareDetailsModal?.querySelector('[data-software-detail-accounts]');
            if (accountsBody) {
                let accounts = [];
                try {
                    accounts = JSON.parse(row.dataset.softwareAccounts || '[]');
                } catch {
                    accounts = [];
                }

                accountsBody.replaceChildren();
                if (accounts.length === 0) {
                    const emptyRow = document.createElement('tr');
                    const emptyCell = document.createElement('td');
                    emptyCell.colSpan = 3;
                    emptyCell.textContent = 'No login accounts have been added.';
                    emptyRow.append(emptyCell);
                    accountsBody.append(emptyRow);
                } else {
                    accounts.forEach((account) => {
                        const accountRow = document.createElement('tr');
                        [account.name, '••••••••', '••••••••'].forEach((value) => {
                            const cell = document.createElement('td');
                            cell.textContent = value;
                            accountRow.append(cell);
                        });
                        accountsBody.append(accountRow);
                    });
                }
            }

            const addAccountButton = softwareDetailsModal?.querySelector('[data-software-add-account]');
            if (addAccountButton) {
                addAccountButton.dataset.softwareAccountUrl = row.dataset.softwareAccountUrl;
                addAccountButton.dataset.softwareId = row.dataset.softwareId;
            }

            softwareDetailsModal?.showModal();
        });
    });

    const addAccountButton = softwareDetailsModal?.querySelector('[data-software-add-account]');
    addAccountButton?.addEventListener('click', () => {
        const accountModal = document.querySelector('#software-account-modal');
        const accountForm = accountModal?.querySelector('.software-account-form');
        if (!accountModal || !accountForm) {
            throw new Error('Software account form is unavailable.');
        }

        accountForm.action = addAccountButton.dataset.softwareAccountUrl;
        accountForm.querySelector('[name="account_software_id"]').value = addAccountButton.dataset.softwareId;
        softwareDetailsModal.close();
        accountModal.showModal();
    });

}

const softwareRegistrationForm = document.querySelector('#software-modal form');

if (softwareRegistrationForm) {
    const licenseTypeInput = softwareRegistrationForm.querySelector('[data-software-license-type-input]');
    const licenseCountInput = softwareRegistrationForm.querySelector('[data-software-license-count]');
    const seatsUsedInput = softwareRegistrationForm.querySelector('[data-software-seats-used]');
    const renewalDateInput = softwareRegistrationForm.querySelector('[data-software-renewal-date]');
    const renewalRequiredMarker = softwareRegistrationForm.querySelector('[data-software-renewal-required]');
    const activationDateInput = softwareRegistrationForm.querySelector('[data-software-activation-date]');
    const activationRequiredMarker = softwareRegistrationForm.querySelector('[data-software-activation-required]');
    const durationInput = softwareRegistrationForm.querySelector('[data-software-duration]');
    const durationUnitInput = softwareRegistrationForm.querySelector('[data-software-duration-unit]');
    const durationRequiredMarker = softwareRegistrationForm.querySelector('[data-software-duration-required]');
    const productKeyInput = softwareRegistrationForm.querySelector('[data-software-product-key]');
    const productKeyRequiredMarker = softwareRegistrationForm.querySelector('[data-software-product-key-required]');
    const assignmentList = softwareRegistrationForm.querySelector('[data-software-assignment-list]');
    const seatSummary = softwareRegistrationForm.querySelector('[data-software-seat-summary]');
    const addAssignmentButton = softwareRegistrationForm.querySelector('[data-add-software-assignment]');

    const updateSoftwareLicenseFields = () => {
        const isFreeware = licenseTypeInput.value === 'Freeware';
        const needsDuration = licenseTypeInput.value === 'Subscription' || licenseTypeInput.value === 'Volume License';
        const needsProductKey = needsDuration || licenseTypeInput.value === 'Perpetual';

        licenseCountInput.required = !isFreeware;
        licenseCountInput.disabled = isFreeware;
        seatsUsedInput.disabled = isFreeware;
        activationDateInput.required = needsDuration;
        durationInput.required = needsDuration;
        durationInput.max = durationUnitInput.value === 'years' ? '10' : '120';
        durationUnitInput.required = needsDuration;
        productKeyInput.required = needsProductKey;
        productKeyRequiredMarker.hidden = !needsProductKey;
        renewalRequiredMarker.hidden = !needsDuration;
        activationRequiredMarker.hidden = !needsDuration;
        durationRequiredMarker.hidden = !needsDuration;
        renewalDateInput.disabled = isFreeware || licenseTypeInput.value === 'Perpetual';

        if (isFreeware) {
            licenseCountInput.value = '';
            seatsUsedInput.value = '0';
            renewalDateInput.value = '';
        }

        if (licenseTypeInput.value === 'Perpetual') {
            activationDateInput.value = activationDateInput.value;
            durationInput.value = '';
            renewalDateInput.value = '';
        }

        assignmentList?.querySelectorAll('input, select').forEach((field) => {
            field.disabled = isFreeware;
        });
        if (isFreeware) {
            softwareRegistrationForm.querySelector('[data-add-software-assignment]')?.setAttribute('disabled', 'disabled');
        } else {
            softwareRegistrationForm.querySelector('[data-add-software-assignment]')?.removeAttribute('disabled');
        }

        calculateRenewalDate();
        updateSeatSummary();
    };

    const calculateRenewalDate = () => {
        if (!activationDateInput.value || !durationInput.value) {
            if (licenseTypeInput.value !== 'Perpetual') {
                renewalDateInput.value = '';
            }
            return;
        }

        const activation = new Date(`${activationDateInput.value}T00:00:00`);
        if (Number.isNaN(activation.getTime())) {
            return;
        }

        const durationInMonths = Number(durationInput.value) * (durationUnitInput.value === 'years' ? 12 : 1);
        activation.setMonth(activation.getMonth() + durationInMonths);
        renewalDateInput.value = activation.toISOString().slice(0, 10);
    };

    const updateSeatSummary = () => {
        const total = Number(licenseCountInput.value || 0);
        const rows = Array.from(assignmentList?.querySelectorAll('[data-software-assignment-row]') || []);
        const assigned = rows.filter((row) => {
            const employeeInput = row.querySelector('[data-assignment-user]');
            const licenseEmailInput = row.querySelector('[data-assignment-license-email]');
            const licensePasswordInput = row.querySelector('[data-assignment-license-password]');
            return !employeeInput.disabled && !licenseEmailInput.disabled && !licensePasswordInput.disabled
                && employeeInput.value && licenseEmailInput.value && licensePasswordInput.value;
        }).length;

        seatSummary.textContent = `Total ${total} · Assigned ${assigned} · Available ${Math.max(0, total - assigned)}`;
        addAssignmentButton.disabled = licenseTypeInput.value === 'Freeware'
            || total === 0
            || assigned >= total
            || rows.length > total;
    };

    const validateAssignmentRows = () => {
        let invalidField = null;
        const rows = Array.from(assignmentList?.querySelectorAll('[data-software-assignment-row]') || []);

        rows.forEach((row) => {
            const employeeInput = row.querySelector('[data-assignment-user]');
            const licenseEmailInput = row.querySelector('[data-assignment-license-email]');
            const licensePasswordInput = row.querySelector('[data-assignment-license-password]');
            const seatInput = row.querySelector('[data-assignment-seat]');
            employeeInput.setCustomValidity('');
            licenseEmailInput.setCustomValidity('');
            licensePasswordInput.setCustomValidity('');
            seatInput.setCustomValidity('');

            if (employeeInput.disabled || licenseEmailInput.disabled || licensePasswordInput.disabled) {
                return;
            }

            const hasAssignmentValue = employeeInput.value || licenseEmailInput.value || licensePasswordInput.value;
            if (!hasAssignmentValue) {
                return;
            }

            if (!employeeInput.value) {
                employeeInput.setCustomValidity('Select an employee to complete this assignment.');
                invalidField ??= employeeInput;
            }
            if (!licenseEmailInput.value) {
                licenseEmailInput.setCustomValidity('Enter the license email to complete this assignment.');
                invalidField ??= licenseEmailInput;
            }
            if (!licensePasswordInput.value) {
                licensePasswordInput.setCustomValidity('Enter the license password to complete this assignment.');
                invalidField ??= licensePasswordInput;
            }
        });

        const completedRows = rows.filter((row) => {
            const employeeInput = row.querySelector('[data-assignment-user]');
            const licenseEmailInput = row.querySelector('[data-assignment-license-email]');
            const licensePasswordInput = row.querySelector('[data-assignment-license-password]');
            return !employeeInput.disabled && !licenseEmailInput.disabled && !licensePasswordInput.disabled
                && employeeInput.value && licenseEmailInput.value && licensePasswordInput.value;
        });
        const total = Number(licenseCountInput.value || 0);
        const seatNumbers = new Set();
        completedRows.forEach((row, index) => {
            const seatInput = row.querySelector('[data-assignment-seat]');
            const seatNumber = Number(seatInput.value);

            if (!seatInput.value) {
                seatInput.setCustomValidity('Enter a seat number for this assignment.');
                invalidField ??= seatInput;
            } else if (index >= total) {
                seatInput.setCustomValidity('Assigned seats cannot exceed the total license seats.');
                invalidField ??= seatInput;
            } else if (seatNumber > total) {
                seatInput.setCustomValidity('Seat number cannot exceed the total license seats.');
                invalidField ??= seatInput;
            } else if (seatNumbers.has(seatNumber)) {
                seatInput.setCustomValidity('Each assigned seat must have a unique seat number.');
                invalidField ??= seatInput;
            }

            seatNumbers.add(seatNumber);
        });

        return invalidField;
    };

    assignmentList?.addEventListener('change', (event) => {
        const employeeSelect = event.target.closest('[data-assignment-user]');
        if (employeeSelect) {
            const row = employeeSelect.closest('[data-software-assignment-row]');
            const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
            row.querySelector('[data-assignment-email]').value = selectedOption?.dataset.email || '';
        }
        validateAssignmentRows();
        updateSeatSummary();
    });

    assignmentList?.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-software-assignment]');
        if (!removeButton) {
            return;
        }

        const row = removeButton.closest('[data-software-assignment-row]');
        if (assignmentList.querySelectorAll('[data-software-assignment-row]').length === 1) {
            row.querySelectorAll('input, select').forEach((field) => {
                field.setCustomValidity('');
                if (field.dataset.assignmentSeat) {
                    field.value = '1';
                } else {
                    field.value = '';
                }
                if (field.tagName === 'SELECT') {
                    field.selectedIndex = 0;
                }
            });
        } else {
            row.remove();
        }

        validateAssignmentRows();
        updateSeatSummary();
    });

    addAssignmentButton?.addEventListener('click', () => {
        const rows = Array.from(assignmentList.querySelectorAll('[data-software-assignment-row]'));
        const currentIndexes = rows.map((row) => {
            const assignmentName = row.querySelector('[name^="assignments["]')?.name || '';
            return Number(assignmentName.match(/assignments\[(\d+)\]/)?.[1] || 0);
        });
        const nextIndex = Math.max(...currentIndexes) + 1;
        const assignedSeats = new Set(rows.filter((row) => {
            return row.querySelector('[data-assignment-user]').value
                && row.querySelector('[data-assignment-license-email]').value
                && row.querySelector('[data-assignment-license-password]').value;
        }).map((row) => Number(row.querySelector('[data-assignment-seat]').value)));
        let nextAvailableSeat = 1;
        while (assignedSeats.has(nextAvailableSeat) && nextAvailableSeat <= Number(licenseCountInput.value || 0)) {
            nextAvailableSeat += 1;
        }
        const template = assignmentList.querySelector('[data-software-assignment-row]');
        if (!template) {
            return;
        }

        const row = template.cloneNode(true);
        row.querySelectorAll('input, select').forEach((field) => {
            const name = field.getAttribute('name');
            if (name) {
                field.setAttribute('name', name.replace(/\[\d+\]/, `[${nextIndex}]`));
            }
            if (field.tagName === 'INPUT') {
                if (field.dataset.assignmentSeat) {
                    field.value = String(nextAvailableSeat);
                } else {
                    field.value = '';
                }
            }
            if (field.tagName === 'SELECT') {
                field.selectedIndex = 0;
            }
        });
        assignmentList.append(row);
        updateSeatSummary();
    });

    let previousDurationUnit = durationUnitInput.value;
    durationUnitInput.addEventListener('change', () => {
        const nextDurationUnit = durationUnitInput.value;
        if (durationInput.value) {
            const durationInMonths = Number(durationInput.value) * (previousDurationUnit === 'years' ? 12 : 1);
            durationInput.value = nextDurationUnit === 'years'
                ? (durationInMonths % 12 === 0 ? String(durationInMonths / 12) : '')
                : String(durationInMonths);
        }
        previousDurationUnit = nextDurationUnit;
        durationInput.max = nextDurationUnit === 'years' ? '10' : '120';
        calculateRenewalDate();
    });
    activationDateInput.addEventListener('change', calculateRenewalDate);
    durationInput.addEventListener('input', calculateRenewalDate);
    licenseCountInput.addEventListener('input', updateSeatSummary);
    softwareRegistrationForm.addEventListener('submit', (event) => {
        const invalidAssignmentField = validateAssignmentRows();
        if (invalidAssignmentField) {
            event.preventDefault();
            invalidAssignmentField.reportValidity();
            return;
        }

        assignmentList?.querySelectorAll('[data-software-assignment-row]').forEach((row) => {
            const employee = row.querySelector('[data-assignment-user]');
            const licenseEmail = row.querySelector('[data-assignment-license-email]');
            const licensePassword = row.querySelector('[data-assignment-license-password]');
            if (!employee?.value || !licenseEmail?.value || !licensePassword?.value) {
                row.querySelectorAll('input, select').forEach((field) => {
                    field.disabled = true;
                });
            }
        });
    });

    licenseTypeInput.addEventListener('change', updateSoftwareLicenseFields);
    updateSoftwareLicenseFields();

    const wizardSteps = Array.from(softwareRegistrationForm.querySelectorAll('[data-software-wizard-step]'));
    const progressSteps = Array.from(softwareRegistrationForm.querySelectorAll('[data-software-progress-step]'));
    const backButton = softwareRegistrationForm.querySelector('[data-software-wizard-back]');
    const nextButton = softwareRegistrationForm.querySelector('[data-software-wizard-next]');
    const saveButton = softwareRegistrationForm.querySelector('[data-software-wizard-save]');
    let currentWizardStep = 0;

    const showWizardStep = (stepIndex) => {
        currentWizardStep = Math.max(0, Math.min(wizardSteps.length - 1, stepIndex));

        wizardSteps.forEach((step, index) => {
            step.hidden = index !== currentWizardStep;
        });
        progressSteps.forEach((step, index) => {
            step.classList.toggle('active', index === currentWizardStep);
            step.classList.toggle('complete', index < currentWizardStep);
        });

        backButton.hidden = currentWizardStep === 0;
        nextButton.hidden = currentWizardStep === wizardSteps.length - 1;
        saveButton.hidden = currentWizardStep !== wizardSteps.length - 1;
    };

    const validateWizardStep = () => {
        const invalidAssignmentField = currentWizardStep === 1 ? validateAssignmentRows() : null;
        if (invalidAssignmentField) {
            invalidAssignmentField.reportValidity();
            return false;
        }

        const visibleFields = Array.from(wizardSteps[currentWizardStep].querySelectorAll('input, select'));
        const invalidField = visibleFields.find((field) => !field.disabled && !field.checkValidity());

        if (invalidField) {
            invalidField.reportValidity();
            return false;
        }

        return true;
    };

    nextButton.addEventListener('click', () => {
        if (validateWizardStep()) {
            showWizardStep(currentWizardStep + 1);
        }
    });

    backButton.addEventListener('click', () => {
        showWizardStep(currentWizardStep - 1);
    });

    showWizardStep(0);
}

const softwareEditModal = document.querySelector('#software-edit-modal');

if (softwareEditModal) {
    const durationInput = softwareEditModal.querySelector('[data-edit-duration]');
    const durationUnitInput = softwareEditModal.querySelector('[data-edit-duration-unit]');
    let previousDurationUnit = 'months';

    durationUnitInput.addEventListener('change', () => {
        const nextDurationUnit = durationUnitInput.value;
        if (durationInput.value) {
            const durationInMonths = Number(durationInput.value) * (previousDurationUnit === 'years' ? 12 : 1);
            durationInput.value = nextDurationUnit === 'years'
                ? (durationInMonths % 12 === 0 ? String(durationInMonths / 12) : '')
                : String(durationInMonths);
        }
        previousDurationUnit = nextDurationUnit;
        durationInput.max = nextDurationUnit === 'years' ? '10' : '120';
    });

    document.querySelectorAll('[data-software-edit]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = softwareEditModal.querySelector('[data-software-edit-form]');
            form.action = button.dataset.editUrl;
            form.querySelector('[data-edit-name]').value = button.dataset.name || '';
            form.querySelector('[data-edit-version]').value = button.dataset.version || '';
            form.querySelector('[data-edit-publisher]').value = button.dataset.publisher || '';
            form.querySelector('[data-edit-category]').value = button.dataset.category || '';
            form.querySelector('[data-edit-license-type]').value = button.dataset.licenseType || 'Subscription';
            form.querySelector('[data-edit-activation]').value = button.dataset.activationDate || '';
            durationUnitInput.value = 'months';
            previousDurationUnit = 'months';
            durationInput.max = '120';
            durationInput.value = button.dataset.durationMonths || '';
            form.querySelector('[data-edit-license-count]').value = button.dataset.licenseCount || '';
            form.querySelector('[data-edit-renewal]').value = button.dataset.renewalDate || '';
            form.querySelector('[data-edit-computer]').value = button.dataset.targetComputer || '';
            softwareEditModal.showModal();
        });
    });
}

const problemRequestDirectory = document.querySelector('[data-problem-request-directory]');

if (problemRequestDirectory) {
    const requestRows = Array.from(problemRequestDirectory.querySelectorAll('[data-request-row]'));
    const searchInput = problemRequestDirectory.querySelector('[data-request-search]');
    const priorityFilter = problemRequestDirectory.querySelector('[data-request-priority]');
    const technicianFilter = problemRequestDirectory.querySelector('[data-request-technician]');
    const emptyState = problemRequestDirectory.querySelector('[data-request-empty]');
    const summary = problemRequestDirectory.querySelector('[data-request-summary]');
    const pagination = createTablePagination(
        requestRows,
        problemRequestDirectory.querySelector('.request-pagination'),
        summary,
        emptyState,
        'requests',
    );
    const tabs = Array.from(problemRequestDirectory.querySelectorAll('[data-request-tab]'));
    let activeTab = 'all';
    let filteredRequests = requestRows;

    const filterRequests = () => {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const priority = priorityFilter.value;
        const technician = technicianFilter.value;

        filteredRequests = requestRows.filter((row) => {
            const matchesSearch = row.textContent.toLowerCase().includes(searchTerm);
            const matchesPriority = !priority || row.dataset.requestPriority === priority;
            const matchesTechnician = !technician || row.dataset.requestTechnician === technician;
            const matchesTab = activeTab === 'all' || row.dataset.requestStatus === activeTab;

            return matchesSearch && matchesPriority && matchesTechnician && matchesTab;
        });

        pagination.update(filteredRequests);
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activeTab = tab.dataset.requestTab;

            tabs.forEach((item) => {
                const isActive = item === tab;
                item.classList.toggle('active', isActive);
                item.setAttribute('aria-selected', String(isActive));
            });

            filterRequests();
        });
    });

    searchInput.addEventListener('input', filterRequests);
    priorityFilter.addEventListener('change', filterRequests);
    technicianFilter.addEventListener('change', filterRequests);
    filterRequests();

    document.querySelector('[data-export-requests]').addEventListener('click', () => {
        const rows = [
            Array.from(problemRequestDirectory.querySelectorAll('thead th'))
                .slice(0, -1)
                .map((cell) => cell.textContent.trim()),
            ...filteredRequests.map((row) => Array.from(row.cells)
                .slice(0, -1)
                .map((cell) => cell.textContent.trim().replace(/\s+/g, ' '))),
        ];
        const csv = rows
            .map((row) => row.map((value) => `"${value.replace(/"/g, '""')}"`).join(','))
            .join('\r\n');
        const downloadUrl = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
        const downloadLink = document.createElement('a');

        downloadLink.href = downloadUrl;
        downloadLink.download = 'problem-requests.csv';
        downloadLink.click();
        window.setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
    });

    const requestModal = document.querySelector('#request-view-modal');
    const requestForm = requestModal?.querySelector('#request-update-form');
    const ticketFeedback = requestModal?.querySelector('[data-ticket-feedback]');
    const ticketPrintButton = requestModal?.querySelector('[data-ticket-print]');
    const ticketSignatureMode = requestModal?.querySelector('[data-ticket-signature-mode]');
    const signatureCanvas = requestModal?.querySelector('[data-ticket-signature-canvas]');
    const signatureDataInput = requestModal?.querySelector('[data-ticket-signature-data]');
    const signatureElectronicPanel = requestModal?.querySelector('[data-ticket-electronic-signature]');
    const signaturePenGuidance = requestModal?.querySelector('[data-ticket-pen-guidance]');
    const signaturePenLine = requestModal?.querySelector('[data-ticket-pen-line]');
    const technicianNameInput = requestModal?.querySelector('[name="ticket_service_technician"]');
    const saveRequestButton = requestForm?.querySelector('button[type="submit"]');

    if (!requestModal || !requestForm) {
        throw new Error('Problem request management requires its dialog and update form.');
    }

    const signatureContext = signatureCanvas?.getContext('2d');

    if (!ticketFeedback || !ticketPrintButton || !ticketSignatureMode || !signatureCanvas
        || !signatureDataInput || !signatureElectronicPanel || !signaturePenGuidance
        || !signaturePenLine || !technicianNameInput || !saveRequestButton) {
        throw new Error('Problem request management requires its service ticket controls.');
    }

    const electronicSignatureOption = ticketSignatureMode.querySelector('option[value="electronic"]');

    if (!signatureContext && electronicSignatureOption) {
        electronicSignatureOption.disabled = true;
    }

    let activeTicketLoad = 0;
    let isDrawingSignature = false;
    let hasSignature = false;

    if (signatureContext) {
        signatureContext.lineWidth = 3;
        signatureContext.lineCap = 'round';
        signatureContext.lineJoin = 'round';
        signatureContext.strokeStyle = '#1f2c24';
    }

    const clearSignatureCanvas = () => {
        signatureContext?.clearRect(0, 0, signatureCanvas.width, signatureCanvas.height);
        signatureDataInput.value = '';
        hasSignature = false;
    };

    const restoreSignature = (signatureData, loadId) => {
        signatureContext?.clearRect(0, 0, signatureCanvas.width, signatureCanvas.height);
        signatureDataInput.value = signatureData || '';
        hasSignature = false;

        if (!signatureData || !signatureContext) {
            return;
        }

        const signatureImage = new Image();

        signatureImage.addEventListener('load', () => {
            if (loadId !== activeTicketLoad) {
                return;
            }

            signatureContext.clearRect(0, 0, signatureCanvas.width, signatureCanvas.height);
            signatureContext.drawImage(signatureImage, 0, 0, signatureCanvas.width, signatureCanvas.height);
            hasSignature = true;
        });

        signatureImage.addEventListener('error', () => {
            if (loadId !== activeTicketLoad) {
                return;
            }

            signatureDataInput.value = '';
            ticketFeedback.textContent = 'The saved signature could not be displayed. Draw it again before saving.';
            ticketFeedback.hidden = false;
            console.error('A saved service ticket signature could not be displayed.');
        });

        signatureImage.src = signatureData;
    };

    const updateSignatureMode = () => {
        if (!signatureContext) {
            ticketSignatureMode.value = 'pen';
        }

        const electronicSignature = ticketSignatureMode.value === 'electronic';

        signatureElectronicPanel.hidden = !electronicSignature;
        signaturePenGuidance.hidden = electronicSignature;
        signaturePenLine.hidden = electronicSignature;
        technicianNameInput.required = electronicSignature;
    };

    const setTicketField = (name, value) => {
        const field = requestForm.elements.namedItem(name);

        if (field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement) {
            field.value = value || '';
        }
    };

    const setRequestDetail = (name, value, fallback = '') => {
        const detail = requestModal.querySelector(`[data-request-detail="${name}"]`);

        if (detail) {
            detail.textContent = value || fallback;
        }
    };

    const setRequestAttachment = (row) => {
        const attachment = requestModal.querySelector('[data-request-detail="attachment"]');

        if (row.dataset.requestAttachmentUrl) {
            const attachmentLink = document.createElement('a');
            attachmentLink.href = row.dataset.requestAttachmentUrl;
            attachmentLink.textContent = row.dataset.requestAttachment;
            attachment.replaceChildren(attachmentLink);

            return;
        }

        attachment.textContent = 'No attachment provided.';
    };

    const openRequest = async (row, preserveSubmittedValues = false) => {
        const loadId = ++activeTicketLoad;

        requestForm.action = row.dataset.requestUpdateUrl;
        requestForm.querySelector('[name="reopen_request_number"]').value = row.dataset.requestNumber;

        setRequestDetail('number', row.dataset.requestNumber);
        setRequestDetail('requester', row.dataset.requestRequester);
        setRequestDetail('asset', row.dataset.requestAsset);
        setRequestDetail('category', row.dataset.requestCategory, 'Not provided');
        setRequestDetail('priority', row.dataset.requestPriorityLabel);
        setRequestDetail('issue', row.dataset.requestIssue);
        setRequestDetail('description', row.dataset.requestDescription, 'No additional description provided.');
        setRequestAttachment(row);
        setRequestDetail('created', row.dataset.requestCreated);

        const statusBadge = requestModal.querySelector('[data-request-detail="status"]');
        statusBadge.className = `request-view-status request-${row.dataset.requestStatus}`;
        statusBadge.textContent = row.dataset.requestStatusLabel;

        if (!preserveSubmittedValues) {
            requestForm.querySelector('[name="priority"]').value = row.dataset.requestPriority;
            requestForm.querySelector('[name="status"]').value = row.dataset.requestStatus;
            requestForm.querySelector('[name="assigned_to"]').value = row.dataset.requestTechnician;
            [
                'ticket_serial_number',
                'ticket_equipment_type',
                'ticket_inspection_defects',
                'ticket_service_rendered',
                'ticket_remarks',
                'ticket_service_technician',
                'ticket_noted_by',
                'ticket_acknowledged_by',
            ].forEach((name) => setTicketField(name, ''));
            ticketSignatureMode.value = 'pen';
            restoreSignature('', loadId);
        }

        requestModal.showModal();

        if (preserveSubmittedValues) {
            ticketFeedback.textContent = 'Electronic signatures are unavailable in this browser. You can print and sign the ticket instead.';
            ticketFeedback.hidden = Boolean(signatureContext);
            ticketPrintButton.disabled = false;
            saveRequestButton.disabled = false;
            updateSignatureMode();
            restoreSignature(signatureDataInput.value, loadId);

            return;
        }

        ticketFeedback.textContent = 'Loading ticket details...';
        ticketFeedback.hidden = false;
        ticketPrintButton.disabled = true;
        saveRequestButton.disabled = true;
        updateSignatureMode();

        try {
            const response = await fetch(row.dataset.requestTicketUrl, {
                headers: {
                    Accept: 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error(`Ticket details could not be loaded (HTTP ${response.status}).`);
            }

            const ticket = await response.json();

            if (loadId !== activeTicketLoad) {
                return;
            }

            setTicketField('ticket_serial_number', ticket.ticket_serial_number || row.dataset.requestAsset);
            setTicketField('ticket_equipment_type', ticket.ticket_equipment_type);
            setTicketField('ticket_inspection_defects', ticket.ticket_inspection_defects);
            setTicketField('ticket_service_rendered', ticket.ticket_service_rendered);
            setTicketField('ticket_remarks', ticket.ticket_remarks);
            setTicketField('ticket_service_technician', ticket.ticket_service_technician || row.dataset.requestTechnician);
            setTicketField('ticket_noted_by', ticket.ticket_noted_by);
            setTicketField('ticket_acknowledged_by', ticket.ticket_acknowledged_by);
            ticketSignatureMode.value = ticket.ticket_signature_mode || 'pen';
            updateSignatureMode();
            restoreSignature(ticket.ticket_signature_data, loadId);
            ticketFeedback.textContent = 'Electronic signatures are unavailable in this browser. You can print and sign the ticket instead.';
            ticketFeedback.hidden = Boolean(signatureContext);
            ticketPrintButton.disabled = false;
            saveRequestButton.disabled = false;
        } catch (error) {
            if (loadId !== activeTicketLoad) {
                return;
            }

            console.error('Unable to load service ticket details.', error);
            ticketFeedback.textContent = 'Could not load saved ticket details. Close and reopen this request to try again.';
            ticketFeedback.hidden = false;
        }
    };

    ticketSignatureMode.addEventListener('change', updateSignatureMode);

    if (signatureContext) {
        signatureCanvas.addEventListener('pointerdown', (event) => {
            if (ticketSignatureMode.value !== 'electronic') {
                return;
            }

            event.preventDefault();
            signatureCanvas.setPointerCapture(event.pointerId);
            const bounds = signatureCanvas.getBoundingClientRect();
            const x = (event.clientX - bounds.left) * signatureCanvas.width / bounds.width;
            const y = (event.clientY - bounds.top) * signatureCanvas.height / bounds.height;

            signatureContext.beginPath();
            signatureContext.moveTo(x, y);
            signatureContext.lineTo(x, y);
            signatureContext.stroke();
            isDrawingSignature = true;
            hasSignature = true;
        });

        signatureCanvas.addEventListener('pointermove', (event) => {
            if (!isDrawingSignature) {
                return;
            }

            const bounds = signatureCanvas.getBoundingClientRect();
            const x = (event.clientX - bounds.left) * signatureCanvas.width / bounds.width;
            const y = (event.clientY - bounds.top) * signatureCanvas.height / bounds.height;

            signatureContext.lineTo(x, y);
            signatureContext.stroke();
        });

        ['pointerup', 'pointercancel', 'lostpointercapture'].forEach((eventName) => {
            signatureCanvas.addEventListener(eventName, () => {
                isDrawingSignature = false;
            });
        });
    }

    requestModal.querySelector('[data-ticket-signature-clear]').addEventListener('click', clearSignatureCanvas);
    ticketPrintButton.addEventListener('click', () => window.print());
    requestForm.addEventListener('submit', () => {
        if (ticketSignatureMode.value === 'electronic' && hasSignature) {
            signatureDataInput.value = signatureCanvas.toDataURL('image/png');
        } else if (ticketSignatureMode.value === 'pen') {
            signatureDataInput.value = '';
        }
    });

    requestRows.forEach((row) => {
        row.querySelector('[data-request-view]').addEventListener('click', () => openRequest(row));
    });

    requestModal.querySelectorAll('[data-request-view-close]').forEach((button) => {
        button.addEventListener('click', () => requestModal.close());
    });

    requestModal.addEventListener('click', (event) => {
        if (event.target === requestModal) {
            requestModal.close();
        }
    });

    const requestToReopen = requestModal.dataset.reopenRequest;

    if (requestToReopen) {
        const row = requestRows.find((requestRow) => requestRow.dataset.requestNumber === requestToReopen);

        if (row) {
            openRequest(row, true);
        }
    }
}
