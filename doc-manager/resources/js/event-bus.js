import mitt from 'mitt';

export const SHOW_ERROR_DIALOG = 'SHOW_ERROR_DIALOG';
export const SHOW_SUCCESS_DIALOG = 'SHOW_SUCCESS_DIALOG';

export const emitter = mitt();

export function showErrorDialog(message) {
    emitter.emit(SHOW_ERROR_DIALOG, message);
}

export function showSuccessDialog(message) {
    emitter.emit(SHOW_SUCCESS_DIALOG, message);
}
