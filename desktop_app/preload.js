const { contextBridge, ipcRenderer } = require('electron');

contextBridge.exposeInMainWorld('electronPos', {
  isDesktop: true,
  platform: process.platform,
  printReceipt: (options) => ipcRenderer.invoke('print-receipt', options),
  getPrinters: () => ipcRenderer.invoke('get-printers')
});
