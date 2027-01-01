import handleAddIpLists from './addIpLists';
import handleAutoTrimInputs from './autoTrimInputs';
import handleBackToTop from './backToTop';
import handleClipboardCopy from './clipboardCopy';
import handleConfirmAction from './confirmAction';
import handleCopyCreds from './copyCreds';
import handleCronCommandHelper from './cronCommandHelper';
import handleCronGenerator from './cronGenerator';
import handleDatabaseHints from './databaseHints';
import handleDiscardAllMail from './discardAllMail';
import handleDnsRecordHint from './dnsRecordHint';
import handleDocRootHint from './docRootHint';
import handleEditWebListeners from './editWebListeners';
import handleErrorMessage from './errorHandler';
import focusFirstInput from './focusFirstInput';
import handleFormSubmit from './formSubmit';
import handleFtpAccountHints from './ftpAccountHints';
import handleFtpAccounts from './ftpAccounts';
import handleIpListDataSource from './ipListDataSource';
import handleListSorting from './listSorting';
import handleListUnitSelect from './listUnitSelect';
import handleNameServerInput from './nameServerInput';
import handlePasswordInput from './passwordInput';
import initPjax from './pjax';
import initRrdCharts from './rrdCharts';
import handleStickyToolbar from './stickyToolbar';
import handleSyncEmailValues from './syncEmailValues';
import handleTabPanels from './tabPanels';
import handleToggleAdvanced from './toggleAdvanced';
import handleUnlimitedInput from './unlimitedInput';
import handleUserSubscription from './userSubscription';
import {
	initBulkEdit,
	initFormDirtyTracking,
	initNotifications,
	initReactiveComponents,
} from './vanillaState';
import handleWebDomainOwner from './webDomainOwner';
import handleWebSocketManager from './webSocketManager';
import initWebTerminal from './webTerminal';

let pageAbortController = null;

function initGlobalListeners() {
	handleBackToTop();
	initNotifications();

	// Initialize header/footer reactive components once (outside <main>)
	const header = document.querySelector('header.app-header');
	if (header) {
		initReactiveComponents(header);
	}
	document.querySelectorAll('.updates-banner, .debug-panel').forEach((el) => {
		initReactiveComponents(el);
	});

	initPjax((mainContainer) => {
		initPageListeners(mainContainer);
	});
}

function initPageListeners(scope = document) {
	if (pageAbortController) {
		pageAbortController.abort();
	}
	pageAbortController = new AbortController();
	const { signal } = pageAbortController;

	initReactiveComponents(scope, signal);
	initBulkEdit(scope, signal);
	initFormDirtyTracking(scope, signal);

	handleAddIpLists();
	handleAutoTrimInputs();
	handleConfirmAction();
	handleCopyCreds();
	handleClipboardCopy();
	handleCronCommandHelper();
	handleCronGenerator();
	handleDatabaseHints();
	handleDiscardAllMail();
	handleDnsRecordHint();
	handleDocRootHint();
	handleEditWebListeners();
	handleErrorMessage();
	handleFormSubmit();
	handleFtpAccountHints();
	handleFtpAccounts();
	handleIpListDataSource();
	handleListSorting();
	handleListUnitSelect();
	handleNameServerInput();
	handlePasswordInput();
	handleStickyToolbar();
	handleSyncEmailValues();
	handleTabPanels();
	handleToggleAdvanced();
	handleUnlimitedInput();
	handleUserSubscription();
	handleWebDomainOwner();
	handleWebSocketManager();
	initRrdCharts();
	initWebTerminal();
	focusFirstInput();
}

initGlobalListeners();
initPageListeners(document.querySelector('main.app-content') || document);
