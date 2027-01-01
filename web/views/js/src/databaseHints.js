import { debounce } from './helpers';
import { getGlobals } from './vanillaState';

// Attach listener to database "Name" and "Username" fields to update their hints
export default function handleDatabaseHints() {
	const usernameInput = document.querySelector('.js-db-hint-username');
	const databaseNameInput = document.querySelector('.js-db-hint-database-name');

	if (!usernameInput || !databaseNameInput) {
		return;
	}

	removeUserPrefix(databaseNameInput);
	attachUpdateHintListener(usernameInput);
	attachUpdateHintListener(databaseNameInput);
}

// Remove prefix from "Database" input if it exists during initial load (for editing)
function removeUserPrefix(input) {
	const prefix = getGlobals().USER_PREFIX || '';
	const prefixIndex = input.value.indexOf(prefix);
	if (prefix && prefixIndex === 0) {
		input.value = input.value.slice(prefix.length);
	}
}

function attachUpdateHintListener(input) {
	if (input.value.trim() !== '') {
		updateHint(input);
	}

	input.addEventListener(
		'input',
		debounce((evt) => updateHint(evt.target)),
	);
}

function updateHint(input) {
	const hintElement = input.parentElement.querySelector('.hint');

	if (input.value.trim() === '') {
		hintElement.textContent = '';
	}

	hintElement.textContent = (getGlobals().USER_PREFIX || '') + input.value;
}
