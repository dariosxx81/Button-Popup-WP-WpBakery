# WhatsApp Popup Chat for WordPress

A lightweight, customizable WordPress plugin that adds a stylish "Glassmorphism" WhatsApp chat button to your site. Designed for seamless integration with **WPBakery Page Builder**.

## 🚀 Features

- **Modern UI**: Clean, glassmorphism-style popup window with smooth animations.
- **WPBakery Integration**: Custom element available directly in the page builder.
- **Shortcode Support**: Use `[whatsapp_popup]` anywhere on your site.
- **Multiple Instances**: Support for multiple independent buttons on the same page.
- **Customizable**:
  - Phone Number
  - Button Text & Color
  - Popup Title & Welcome Message
  - Pre-filled User Message

## 📦 Installation

1. Download the repository as a ZIP file.
2. Go to your WordPress Dashboard: **Plugins > Add New > Upload Plugin**.
3. Upload the ZIP file and click **Install Now**.
4. **Activate** the plugin.

## 🛠️ Usage

### Using WPBakery Page Builder
1. Edit a page with WPBakery.
2. Click **Add Element** and search for "WhatsApp Popup".
3. Configure the settings (Phone, Messages, Colors) in the popup modal.
4. Save and Publish.

### Using Shortcode
You can manually insert the button using the shortcode:

```shortcode
[whatsapp_popup 
    phone_number="393331234567" 
    button_text="Chat with us" 
    button_color="#25D366"
    text_color="#FFFFFF"
    popup_title="Need Help?" 
    popup_message="Hi there! How can we assist you today?"
    prefilled_message="I'm interested in your services."
]
```

## 📂 File Structure

```
/whatsapp-popup-chat/
├── assets/
│   ├── style.css      # Glassmorphism styles and animations
│   └── script.js      # jQuery logic for popup toggle
├── whatsapp-popup-chat.php  # Main plugin file & WPBakery mapping
└── README.md
```

## 📝 License

This project is licensed under the GPL-2.0 License.
