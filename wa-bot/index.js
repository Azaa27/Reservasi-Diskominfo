const venom = require('venom-bot');
const express = require('express');
const axios = require('axios');

const app = express();
app.use(express.json());

let clientGlobal;

// Config: sesuaikan URL Laravel webhook dan port API Venom
const LARAVEL_WEBHOOK_URL = 'http://localhost:8000/api/whatsapp/webhook';
const API_PORT = 3000;

venom
  .create({
    session: 'session-reservasi',
    multidevice: true,
    useChrome: false,
    browserArgs: ['--headless=new'],
  })
  .then((client) => {
    clientGlobal = client;
    setupMessageListener(client);
    setupExpressRoutes();
  })
  .catch((error) => {
    console.error('Error creating venom client:', error);
  });

// Fungsi: Setup listener pesan masuk dari WhatsApp
function setupMessageListener(client) {
  client.onMessage(async (message) => {
    if (!message.isGroupMsg && message.body) {
      try {
        await sendToLaravelWebhook({
          from: message.from,
          body: message.body,
        });
      } catch (error) {
        console.error('Failed to send webhook to Laravel:', error);
      }
    }
  });
}

// Fungsi: Kirim payload ke Laravel webhook
async function sendToLaravelWebhook(payload) {
  await axios.post(LARAVEL_WEBHOOK_URL, payload);
}

// Fungsi: Setup route API Venom untuk kirim pesan dan lainnya
function setupExpressRoutes() {
  // Kirim pesan teks
  app.post('/send-message', async (req, res) => {
    const { to, message } = req.body;

    if (!to || !message) {
      return res.status(400).json({ status: false, message: 'to & message required' });
    }

    try {
  const sent = await clientGlobal.sendText(to, message);
  console.log(`✅ Pesan berhasil dikirim ke ${to}: ${message}`);
  res.status(200).json({ status: true, response: sent });
} catch (err) {
  console.error(`❌ Gagal kirim pesan ke ${to}:`, err);
  res.status(500).json({ status: false, error: err.toString() });
}
  });

  // Ambil list grup WhatsApp
  app.get('/get-groups', async (_, res) => {
    try {
      const chats = await clientGlobal.getAllChats();
      const groups = chats
        .filter((chat) => chat.id._serialized.endsWith('@g.us'))
        .map((group) => ({
          name: group.name,
          id: group.id._serialized,
        }));

      res.status(200).json({ status: true, groups });
    } catch (err) {
      console.error('Failed to get groups:', err);
      res.status(500).json({ status: false, error: err.toString() });
    }
  });

  // Kirim file PDF
  app.post('/send-pdf', async (req, res) => {
    const { to, filePath, fileName, caption } = req.body;

    if (!to || !filePath) {
      return res.status(400).json({ status: false, message: 'to & filePath required' });
    }

    try {
      const result = await clientGlobal.sendFile(
        to,
        filePath,
        fileName || 'document.pdf',
        caption || 'Berikut file Anda.'
      );
      res.status(200).json({ status: true, response: result });
    } catch (err) {
      res.status(500).json({ status: false, error: err.toString() });
    }
  });

  app.listen(API_PORT, () => {
    console.log(`Venom Bot API listening on port ${API_PORT}`);
  });
}
