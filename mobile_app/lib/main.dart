import 'dart:async';
import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_inappwebview/flutter_inappwebview.dart';
import 'package:print_bluetooth_thermal/print_bluetooth_thermal.dart';
import 'package:esc_pos_utils_plus/esc_pos_utils_plus.dart' hide Barcode;
import 'package:mobile_scanner/mobile_scanner.dart';
import 'package:permission_handler/permission_handler.dart';
import 'package:shared_preferences/shared_preferences.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();

  // Android InAppWebView Platform Init
  if (!kIsWeb && defaultTargetPlatform == TargetPlatform.android) {
    await InAppWebViewController.setWebContentsDebuggingEnabled(kDebugMode);
  }

  runApp(const MultiShopPosApp());
}

class MultiShopPosApp extends StatelessWidget {
  const MultiShopPosApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'SM Cloud IT POS',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(
          seedColor: const Color(0xFF872C00),
          primary: const Color(0xFF872C00),
          secondary: const Color(0xFFFF6B00),
        ),
        useMaterial3: true,
        scaffoldBackgroundColor: const Color(0xFFF8FAFC),
      ),
      home: const PosWebViewScreen(),
    );
  }
}

class PosWebViewScreen extends StatefulWidget {
  const PosWebViewScreen({super.key});

  @override
  State<PosWebViewScreen> createState() => _PosWebViewScreenState();
}

class _PosWebViewScreenState extends State<PosWebViewScreen> {
  final GlobalKey webViewKey = GlobalKey();
  InAppWebViewController? webViewController;
  PullToRefreshController? pullToRefreshController;

  final String targetUrl = "https://demopos.smcloudit.top";
  double progress = 0;
  bool isOffline = false;
  bool isPrinterConnected = false;
  String connectedPrinterName = "No Printer Connected";
  String paperSize = "58mm"; // 58mm or 80mm

  @override
  void initState() {
    super.initState();
    _initPullToRefresh();
    _initBluetoothAndPermissions();
  }

  void _initPullToRefresh() {
    pullToRefreshController = PullToRefreshController(
      settings: PullToRefreshSettings(
        color: const Color(0xFF872C00),
      ),
      onRefresh: () async {
        if (defaultTargetPlatform == TargetPlatform.android) {
          webViewController?.reload();
        } else if (defaultTargetPlatform == TargetPlatform.iOS) {
          webViewController?.loadUrl(
            urlRequest: URLRequest(url: await webViewController?.getUrl()),
          );
        }
      },
    );
  }

  Future<void> _initBluetoothAndPermissions() async {
    // Request permissions
    await [
      Permission.camera,
      Permission.bluetooth,
      Permission.bluetoothScan,
      Permission.bluetoothConnect,
      Permission.location,
    ].request();

    // Check saved printer
    final prefs = await SharedPreferences.getInstance();
    paperSize = prefs.getString('paper_size') ?? '58mm';
    final savedMac = prefs.getString('saved_printer_mac');
    final savedName = prefs.getString('saved_printer_name');

    if (savedMac != null && savedMac.isNotEmpty) {
      bool connected = await PrintBluetoothThermal.connect(macPrinterAddress: savedMac);
      if (mounted) {
        setState(() {
          isPrinterConnected = connected;
          if (connected) {
            connectedPrinterName = savedName ?? savedMac;
          }
        });
      }
    }
  }

  // =========================================================================
  // BLUETOOTH THERMAL PRINTING
  // =========================================================================
  Future<void> _showPrinterDialog() async {
    List<BluetoothInfo> availablePrinters = [];
    bool isScanning = true;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setModalState) {
            if (isScanning) {
              PrintBluetoothThermal.pairedBluetooths.then((printers) {
                setModalState(() {
                  availablePrinters = printers;
                  isScanning = false;
                });
              });
            }

            return Container(
              padding: const EdgeInsets.all(20),
              height: 480,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        "Bluetooth Thermal Printer",
                        style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                      IconButton(
                        icon: const Icon(Icons.close),
                        onPressed: () => Navigator.pop(context),
                      ),
                    ],
                  ),
                  const Divider(),
                  Row(
                    children: [
                      const Text("Paper Width: "),
                      DropdownButton<String>(
                        value: paperSize,
                        items: const [
                          DropdownMenuItem(value: "58mm", child: Text("58mm (2-inch)")),
                          DropdownMenuItem(value: "80mm", child: Text("80mm (3-inch)")),
                        ],
                        onChanged: (val) async {
                          if (val != null) {
                            final prefs = await SharedPreferences.getInstance();
                            await prefs.setString('paper_size', val);
                            setState(() => paperSize = val);
                            setModalState(() => paperSize = val);
                          }
                        },
                      ),
                      const Spacer(),
                      ElevatedButton.icon(
                        icon: const Icon(Icons.print, size: 16),
                        label: const Text("Test Print"),
                        onPressed: isPrinterConnected ? _printTestReceipt : null,
                      ),
                    ],
                  ),
                  const SizedBox(height: 10),
                  const Text("Select Paired Device:", style: TextStyle(fontWeight: FontWeight.bold)),
                  const SizedBox(height: 6),
                  Expanded(
                    child: isScanning
                        ? const Center(child: CircularProgressIndicator())
                        : availablePrinters.isEmpty
                            ? const Center(
                                child: Text(
                                  "No paired Bluetooth printers found.\nPlease pair your printer in Android Bluetooth Settings first.",
                                  textAlign: TextAlign.center,
                                  style: TextStyle(color: Colors.grey),
                                ),
                              )
                            : ListView.builder(
                                itemCount: availablePrinters.length,
                                itemBuilder: (context, index) {
                                  final printer = availablePrinters[index];
                                  final isConnected = isPrinterConnected &&
                                      connectedPrinterName == printer.name;

                                  return Card(
                                    color: isConnected ? Colors.green.shade50 : null,
                                    margin: const EdgeInsets.symmetric(vertical: 4),
                                    child: ListTile(
                                      leading: Icon(
                                        Icons.print,
                                        color: isConnected ? Colors.green : Colors.grey,
                                      ),
                                      title: Text(printer.name),
                                      subtitle: Text(printer.macAdress),
                                      trailing: isConnected
                                          ? const Chip(
                                              label: Text("Connected", style: TextStyle(color: Colors.white, fontSize: 11)),
                                              backgroundColor: Colors.green,
                                            )
                                          : ElevatedButton(
                                              child: const Text("Connect"),
                                              onPressed: () async {
                                                bool ok = await PrintBluetoothThermal.connect(
                                                    macPrinterAddress: printer.macAdress);
                                                final prefs = await SharedPreferences.getInstance();
                                                if (ok) {
                                                  await prefs.setString('saved_printer_mac', printer.macAdress);
                                                  await prefs.setString('saved_printer_name', printer.name);
                                                  setState(() {
                                                    isPrinterConnected = true;
                                                    connectedPrinterName = printer.name;
                                                  });
                                                  setModalState(() {});
                                                  if (context.mounted) {
                                                    ScaffoldMessenger.of(context).showSnackBar(
                                                      SnackBar(content: Text("Connected to ${printer.name}")),
                                                    );
                                                  }
                                                }
                                              },
                                            ),
                                    ),
                                  );
                                },
                              ),
                  ),
                ],
              ),
            );
          },
        );
      },
    );
  }

  Future<void> _printTestReceipt() async {
    final profile = await CapabilityProfile.load();
    final size = paperSize == "80mm" ? PaperSize.mm80 : PaperSize.mm58;
    final generator = Generator(size, profile);
    List<int> bytes = [];

    bytes += generator.text("SM CLOUD IT POS",
        styles: const PosStyles(align: PosAlign.center, bold: true, height: PosTextSize.size2, width: PosTextSize.size2));
    bytes += generator.text("Bluetooth Printer Test", styles: const PosStyles(align: PosAlign.center));
    bytes += generator.hr();
    bytes += generator.row([
      PosColumn(text: "Date/Time:", width: 6),
      PosColumn(text: DateTime.now().toString().substring(0, 16), width: 6, styles: const PosStyles(align: PosAlign.right)),
    ]);
    bytes += generator.row([
      PosColumn(text: "Status:", width: 6),
      PosColumn(text: "SUCCESS (OK)", width: 6, styles: const PosStyles(align: PosAlign.right, bold: true)),
    ]);
    bytes += generator.hr();
    bytes += generator.text("Thank you for choosing SM Cloud IT POS!",
        styles: const PosStyles(align: PosAlign.center));
    bytes += generator.feed(2);
    bytes += generator.cut();

    await PrintBluetoothThermal.writeBytes(bytes);
  }

  Future<void> _printPayloadFromWeb(Map<String, dynamic> data) async {
    if (!isPrinterConnected) {
      _showPrinterDialog();
      return;
    }

    try {
      final profile = await CapabilityProfile.load();
      final size = paperSize == "80mm" ? PaperSize.mm80 : PaperSize.mm58;
      final generator = Generator(size, profile);
      List<int> bytes = [];

      String shopName = data['shop_name'] ?? 'SM CLOUD IT POS';
      String invoiceNo = data['invoice_no'] ?? 'INV-00000';
      String date = data['date'] ?? DateTime.now().toString().substring(0, 10);
      String customer = data['customer'] ?? 'Walk-in Customer';
      List items = data['items'] ?? [];
      double total = (data['total'] ?? 0).toDouble();
      double paid = (data['paid'] ?? 0).toDouble();
      double due = (data['due'] ?? 0).toDouble();

      // Header
      bytes += generator.text(shopName,
          styles: const PosStyles(align: PosAlign.center, bold: true, height: PosTextSize.size2, width: PosTextSize.size2));
      bytes += generator.text("INVOICE / CASH MEMO", styles: const PosStyles(align: PosAlign.center));
      bytes += generator.hr();
      bytes += generator.row([
        PosColumn(text: "Inv: $invoiceNo", width: 7, styles: const PosStyles(bold: true)),
        PosColumn(text: date, width: 5, styles: const PosStyles(align: PosAlign.right)),
      ]);
      bytes += generator.text("Customer: $customer");
      bytes += generator.hr();

      // Table Header
      bytes += generator.row([
        PosColumn(text: "Item", width: 6, styles: const PosStyles(bold: true)),
        PosColumn(text: "Qty", width: 2, styles: const PosStyles(bold: true, align: PosAlign.center)),
        PosColumn(text: "Total", width: 4, styles: const PosStyles(bold: true, align: PosAlign.right)),
      ]);
      bytes += generator.hr();

      // Items
      for (var item in items) {
        String name = item['name'] ?? 'Item';
        int qty = (item['qty'] ?? 1).toInt();
        double subtotal = (item['subtotal'] ?? 0).toDouble();

        bytes += generator.row([
          PosColumn(text: name, width: 6),
          PosColumn(text: "$qty", width: 2, styles: const PosStyles(align: PosAlign.center)),
          PosColumn(text: subtotal.toStringAsFixed(2), width: 4, styles: const PosStyles(align: PosAlign.right)),
        ]);
      }
      bytes += generator.hr();

      // Totals
      bytes += generator.row([
        PosColumn(text: "Total Amount:", width: 7, styles: const PosStyles(bold: true)),
        PosColumn(text: "Tk ${total.toStringAsFixed(2)}", width: 5, styles: const PosStyles(bold: true, align: PosAlign.right)),
      ]);
      bytes += generator.row([
        PosColumn(text: "Paid Amount:", width: 7),
        PosColumn(text: "Tk ${paid.toStringAsFixed(2)}", width: 5, styles: const PosStyles(align: PosAlign.right)),
      ]);
      if (due > 0) {
        bytes += generator.row([
          PosColumn(text: "Due Amount:", width: 7, styles: const PosStyles(bold: true)),
          PosColumn(text: "Tk ${due.toStringAsFixed(2)}", width: 5, styles: const PosStyles(bold: true, align: PosAlign.right)),
        ]);
      }
      bytes += generator.hr();
      bytes += generator.text("Thank you for shopping with us!", styles: const PosStyles(align: PosAlign.center));
      bytes += generator.feed(2);
      bytes += generator.cut();

      await PrintBluetoothThermal.writeBytes(bytes);
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text("Printing failed: $e")),
        );
      }
    }
  }

  // =========================================================================
  // NATIVE CAMERA BARCODE SCANNER
  // =========================================================================
  Future<String?> _openCameraScanner() async {
    var status = await Permission.camera.request();
    if (!status.isGranted) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text("Camera permission is required to scan barcodes")),
        );
      }
      return null;
    }

    String? scannedCode;
    if (!mounted) return null;

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.black,
      builder: (context) {
        return SizedBox(
          height: MediaQuery.of(context).size.height * 0.75,
          child: Column(
            children: [
              AppBar(
                backgroundColor: Colors.transparent,
                foregroundColor: Colors.white,
                title: const Text("Scan Product Barcode"),
                leading: IconButton(
                  icon: const Icon(Icons.close),
                  onPressed: () => Navigator.pop(context),
                ),
              ),
              Expanded(
                child: MobileScanner(
                  onDetect: (capture) {
                    final List<Barcode> barcodes = capture.barcodes;
                    if (barcodes.isNotEmpty && barcodes.first.rawValue != null) {
                      scannedCode = barcodes.first.rawValue;
                      HapticFeedback.mediumImpact();
                      Navigator.pop(context);
                    }
                  },
                ),
              ),
              const Padding(
                padding: EdgeInsets.all(16.0),
                child: Text(
                  "Align barcode or QR code within the frame",
                  style: TextStyle(color: Colors.white70),
                ),
              ),
            ],
          ),
        );
      },
    );

    return scannedCode;
  }

  // =========================================================================
  // BUILD SCREEN
  // =========================================================================
  @override
  Widget build(BuildContext context) {
    return PopScope(
      canPop: false,
      onPopInvokedWithResult: (didPop, result) async {
        if (didPop) return;
        if (webViewController != null && await webViewController!.canGoBack()) {
          webViewController!.goBack();
        } else {
          final shouldExit = await showDialog<bool>(
            context: context,
            builder: (context) => AlertDialog(
              title: const Text("Exit SM Cloud IT POS?"),
              content: const Text("Do you really want to close the POS application?"),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context, false), child: const Text("Cancel")),
                ElevatedButton(onPressed: () => Navigator.pop(context, true), child: const Text("Exit")),
              ],
            ),
          );
          if (shouldExit == true && context.mounted) {
            SystemNavigator.pop();
          }
        }
      },
      child: Scaffold(
        body: SafeArea(
          child: Stack(
            children: [
              isOffline
                  ? Center(
                      child: Padding(
                        padding: const EdgeInsets.all(24.0),
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            const Icon(Icons.wifi_off, size: 64, color: Colors.orange),
                            const SizedBox(height: 16),
                            const Text(
                              "Connection Lost",
                              style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
                            ),
                            const SizedBox(height: 8),
                            const Text(
                              "Unable to reach SM Cloud IT POS server. Please check your internet connection.",
                              textAlign: TextAlign.center,
                              style: TextStyle(color: Colors.grey),
                            ),
                            const SizedBox(height: 24),
                            ElevatedButton.icon(
                              onPressed: () {
                                setState(() => isOffline = false);
                                webViewController?.loadUrl(urlRequest: URLRequest(url: WebUri(targetUrl)));
                              },
                              icon: const Icon(Icons.refresh),
                              label: const Text("Retry Connection"),
                            ),
                          ],
                        ),
                      ),
                    )
                  : InAppWebView(
                      key: webViewKey,
                      initialUrlRequest: URLRequest(url: WebUri(targetUrl)),
                      initialSettings: InAppWebViewSettings(
                        useShouldOverrideUrlLoading: true,
                        mediaPlaybackRequiresUserGesture: false,
                        allowsInlineMediaPlayback: true,
                        javaScriptEnabled: true,
                        javaScriptCanOpenWindowsAutomatically: true,
                        supportZoom: false,
                        domStorageEnabled: true,
                        databaseEnabled: true,
                        clearCache: false,
                        transparentBackground: false,
                      ),
                      shouldOverrideUrlLoading: (controller, navigationAction) async {
                        return NavigationActionPolicy.ALLOW;
                      },
                      onReceivedServerTrustAuthRequest: (controller, challenge) async {
                        return ServerTrustAuthResponse(action: ServerTrustAuthResponseAction.PROCEED);
                      },
                      pullToRefreshController: pullToRefreshController,
                      onWebViewCreated: (controller) {
                        webViewController = controller;

                        // 1. JavaScript Bridge: Open Native Camera Barcode Scanner
                        controller.addJavaScriptHandler(
                          handlerName: 'openBarcodeScanner',
                          callback: (args) async {
                            String? code = await _openCameraScanner();
                            return code;
                          },
                        );

                        // 2. JavaScript Bridge: Print Thermal Receipt via Bluetooth
                        controller.addJavaScriptHandler(
                          handlerName: 'printThermalReceipt',
                          callback: (args) async {
                            if (args.isNotEmpty && args[0] is Map) {
                              await _printPayloadFromWeb(Map<String, dynamic>.from(args[0]));
                              return true;
                            }
                            return false;
                          },
                        );

                        // 3. JavaScript Bridge: Show Bluetooth Printer Settings
                        controller.addJavaScriptHandler(
                          handlerName: 'connectBluetoothPrinter',
                          callback: (args) async {
                            _showPrinterDialog();
                            return isPrinterConnected;
                          },
                        );

                        // 4. JavaScript Bridge: Check Printer Status
                        controller.addJavaScriptHandler(
                          handlerName: 'getPrinterStatus',
                          callback: (args) {
                            return {
                              'connected': isPrinterConnected,
                              'printer_name': connectedPrinterName,
                              'paper_size': paperSize,
                            };
                          },
                        );
                      },
                      onLoadStart: (controller, url) {
                        setState(() {
                          isOffline = false;
                        });
                      },
                      onProgressChanged: (controller, prg) {
                        if (prg == 100) {
                          pullToRefreshController?.endRefreshing();
                        }
                        setState(() {
                          progress = prg / 100;
                        });
                      },
                      onReceivedError: (controller, request, error) {
                        pullToRefreshController?.endRefreshing();
                        if (error.type == WebResourceErrorType.CANNOT_CONNECT_TO_HOST ||
                            error.type == WebResourceErrorType.HOST_LOOKUP) {
                          setState(() {
                            isOffline = true;
                          });
                        }
                      },
                    ),

              // Branded Splash & Loading Overlay with SMCloud IT Logo
              if (progress < 1.0 && !isOffline)
                Container(
                  color: Colors.white,
                  child: Center(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Image.asset(
                          'assets/icon/icon.png',
                          width: 140,
                          height: 140,
                        ),
                        const SizedBox(height: 28),
                        const SizedBox(
                          width: 160,
                          child: LinearProgressIndicator(
                            backgroundColor: Color(0xFFF1F5F9),
                            valueColor: AlwaysStoppedAnimation<Color>(Color(0xFF872C00)),
                          ),
                        ),
                        const SizedBox(height: 18),
                        const Text(
                          "SMCloud IT POS",
                          style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                            color: Color(0xFF1E293B),
                            letterSpacing: 0.5,
                          ),
                        ),
                        const SizedBox(height: 6),
                        const Text(
                          "Connecting to live system...",
                          style: TextStyle(
                            fontSize: 12,
                            color: Color(0xFF64748B),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),

              // Floating Controls for Quick Actions
              Positioned(
                bottom: 16,
                right: 16,
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    FloatingActionButton.small(
                      heroTag: "fabScanner",
                      backgroundColor: const Color(0xFF872C00),
                      foregroundColor: Colors.white,
                      tooltip: "Scan Barcode with Camera",
                      onPressed: () async {
                        String? code = await _openCameraScanner();
                        if (code != null && code.isNotEmpty) {
                          // Inject into web active input
                          webViewController?.evaluateJavascript(source: """
                            (function() {
                              var activeInput = document.querySelector('input[name="barcode"], input[id="barcode_input"], input.search_input, input[type="text"]');
                              if (activeInput) {
                                activeInput.value = "$code";
                                activeInput.dispatchEvent(new Event('input', { bubbles: true }));
                                activeInput.dispatchEvent(new KeyboardEvent('keydown', {'key':'Enter'}));
                              } else {
                                alert("Scanned Barcode: $code");
                              }
                            })();
                          """);
                        }
                      },
                      child: const Icon(Icons.qr_code_scanner),
                    ),
                    const SizedBox(height: 10),
                    FloatingActionButton.small(
                      heroTag: "fabPrinter",
                      backgroundColor: isPrinterConnected ? Colors.green : Colors.blueGrey,
                      foregroundColor: Colors.white,
                      tooltip: "Bluetooth Printer Settings",
                      onPressed: _showPrinterDialog,
                      child: const Icon(Icons.print),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
