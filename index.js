
const { app, BrowserWindow } = require('electron');
const path = require('path');

// Function to create the main window
function createWindow() {
    const win = new BrowserWindow({
        width: 800,
        height: 600,
        webPreferences: {
            nodeIntegration: true,  // Enable Node.js integration (optional)
        }
    });

    // Load the HTML file in the Electron window
    win.loadFile('index.html');
}

// When Electron is ready, create the window
app.whenReady().then(() => {
    createWindow();

    // Quit when all windows are closed (on macOS, it's common to keep apps open until the user quits explicitly)
    app.on('activate', () => {
        if (BrowserWindow.getAllWindows().length === 0) {
            createWindow();
        }
    });
});

// Quit when all windows are closed
app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') {
        app.quit();
    }
});
