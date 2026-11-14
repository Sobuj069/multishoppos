const { app, BrowserWindow, Menu, ipcMain, dialog, session } = require('electron');
const path = require('path');

const TARGET_URL = 'https://demopos.smcloudit.top/login';
let mainWindow = null;

// Ensure single instance
const gotTheLock = app.requestSingleInstanceLock();
if (!gotTheLock) {
  app.quit();
} else {
  app.on('second-instance', () => {
    if (mainWindow) {
      if (mainWindow.isMinimized()) mainWindow.restore();
      mainWindow.focus();
    }
  });

  app.whenReady().then(createWindow);
}

function createWindow() {
  mainWindow = new BrowserWindow({
    width: 1366,
    height: 800,
    minWidth: 1024,
    minHeight: 680,
    title: 'SM Cloud IT POS',
    icon: path.join(__dirname, 'assets', 'icon.png'),
    backgroundColor: '#f8fafc',
    webPreferences: {
      nodeIntegration: false,
      contextIsolation: true,
      preload: path.join(__dirname, 'preload.js'),
      sandbox: false,
      webSecurity: true,
      allowRunningInsecureContent: true
    }
  });

  mainWindow.maximize();

  // Create minimal custom menu
  const menuTemplate = [
    {
      label: 'File',
      submenu: [
        {
          label: 'Reload POS',
          accelerator: 'CmdOrCtrl+R',
          click: () => mainWindow.reload()
        },
        {
          label: 'Hard Reload',
          accelerator: 'CmdOrCtrl+Shift+R',
          click: () => mainWindow.webContents.reloadIgnoringCache()
        },
        { type: 'separator' },
        {
          label: 'Exit',
          accelerator: 'Alt+F4',
          click: () => app.quit()
        }
      ]
    },
    {
      label: 'View',
      submenu: [
        {
          label: 'Toggle Fullscreen (POS Mode)',
          accelerator: 'F11',
          click: () => {
            const isFull = mainWindow.isFullScreen();
            mainWindow.setFullScreen(!isFull);
          }
        },
        { type: 'separator' },
        { role: 'resetZoom' },
        { role: 'zoomIn' },
        { role: 'zoomOut' }
      ]
    },
    {
      label: 'Help',
      submenu: [
        {
          label: 'Developer Tools',
          accelerator: 'F12',
          click: () => mainWindow.webContents.toggleDevTools()
        },
        {
          label: 'About SM Cloud IT POS',
          click: () => {
            dialog.showMessageBox(mainWindow, {
              type: 'info',
              title: 'SM Cloud IT POS Desktop',
              message: 'SM Cloud IT POS Desktop Application v1.0.0',
              detail: 'Supercharged POS & Inventory System powered by SM Cloud IT.'
            });
          }
        }
      ]
    }
  ];

  const menu = Menu.buildFromTemplate(menuTemplate);
  Menu.setApplicationMenu(menu);

  // Load live POS
  mainWindow.loadURL(TARGET_URL);

  // Handle load errors / offline
  mainWindow.webContents.on('did-fail-load', (event, errorCode, errorDescription, validatedURL) => {
    // If not user-aborted (-3)
    if (errorCode !== -3) {
      mainWindow.loadFile(path.join(__dirname, 'offline.html'));
    }
  });

  // Silent thermal printing support from web
  ipcMain.handle('print-receipt', async (event, options = {}) => {
    return new Promise((resolve, reject) => {
      mainWindow.webContents.print(
        {
          silent: options.silent !== undefined ? options.silent : false,
          printBackground: true,
          deviceName: options.deviceName || '',
          margins: { marginType: 'none' }
        },
        (success, errorType) => {
          if (!success) resolve({ success: false, error: errorType });
          else resolve({ success: true });
        }
      );
    });
  });

  // Get list of connected printers
  ipcMain.handle('get-printers', async () => {
    return await mainWindow.webContents.getPrintersAsync();
  });

  mainWindow.on('closed', () => {
    mainWindow = null;
  });
}

app.on('window-all-closed', () => {
  if (process.platform !== 'darwin') {
    app.quit();
  }
});
