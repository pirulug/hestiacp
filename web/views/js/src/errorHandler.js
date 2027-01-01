import { createConfirmationDialog } from './helpers';
import { getGlobals } from './vanillaState';

// Displays page error message/notice in a confirmation dialog
export default function handleErrorMessage() {
	const errorMessage = getGlobals().ERROR_MESSAGE;

	if (errorMessage) {
		createConfirmationDialog({ message: errorMessage });
		if (window.HestiaGlobals) {
			window.HestiaGlobals.ERROR_MESSAGE = '';
		}
	}
}
