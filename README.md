# Custom Events Calendar Plugin

A WordPress plugin that stores and retrieves event details using a custom post type and displays them dynamically within a calendar interface.

**Author:** Namale Fatuma  
**Version:** 1.0.0  
**Requires:** WordPress 6.0+

---

## Features

- Custom Post Type for Events
- FullCalendar integration for visual calendar display
- Shortcodes for embedding events and calendar
- AJAX-powered event management (create, edit, delete)
- Admin settings page for customization
- Filter hooks for developers to customize output
- Responsive event cards with thumbnails

---

## Installation

1. Download or clone this plugin into your WordPress plugins directory:
   ```
   wp-content/plugins/custom-event-calendar/
   ```

2. Activate the plugin from **Plugins > Installed Plugins** in WordPress admin.

3. (Optional) Activate the **Twenty Twenty-Four Child** theme for the full experience.

---

## Getting Started

### Creating Events

1. Go to **Events > Add New** in the WordPress admin dashboard
2. Enter the event title
3. In the **Event Information** meta box (right sidebar), fill in:
   - Event Description
   - Start Date
   - End Date
4. Set a featured image (optional)
5. Click **Publish**

### Managing Events

Navigate to **Events Manager** in the admin menu to:
- View all events in a card layout
- Edit existing events
- Delete events (AJAX-powered, no page refresh)

### Settings

Go to **Events Manager > Event Settings** to configure:
- **Show Past Events**: Toggle whether past events appear in listings

---

## Shortcodes

### `[events_calendar]`

Displays a list of upcoming events.

**Attributes:**
| Attribute | Default | Description |
|-----------|---------|-------------|
| `limit` | `5` | Number of events to display |
| `past_events` | `0` | Set to `1` to include past events |

**Example:**
```php
[events_calendar limit="10" past_events="1"]
```

### `[calendar_events]`

Displays an interactive FullCalendar view.

**Attributes:**
| Attribute | Default | Description |
|-----------|---------|-------------|
| `initial_view` | `dayGridMonth` | Calendar view type |

**Example:**
```php
[calendar_events initial_view="dayGridMonth"]
```

### `[custom_button]`

Renders a styled button link.

**Attributes:**
| Attribute | Default | Description |
|-----------|---------|-------------|
| `text` | `""` | Button text |
| `url` | `#` | Link URL |
| `color` | `""` | Background color |

**Example:**
```php
[custom_button text="View Events" url="/events" color="orange"]
```

---

## File Structure

```
custom-event-calendar/
├── custom-events-calendar.php   # Main plugin file
├── README.md                    # This file
├── css/
│   └── event.css                # Event styling
└── js/
    ├── admin-script.js          # Admin AJAX handlers
    ├── calendar.js              # FullCalendar initialization
    └── delete-event.js          # Delete event AJAX handler
```

---

## Child Theme Integration

The plugin works with the **Twenty Twenty-Four Child** theme which includes:

- Custom block patterns for events
- Event page template (`templates/events.html`)
- Calendar page template (`templates/calendar.html`)
- Single event template (`templates/single.html`)

---

## Admin Pages

| Menu Item | Description |
|-----------|-------------|
| **Events Manager** | View and manage all events |
| **Event Settings** | Configure display options |
| **Calendar** | Visual calendar view in admin |

---

## AJAX Endpoints

| Action | Description |
|--------|-------------|
| `prowp_calendar_events` | Fetch events for calendar display |
| `prowp_delete_event_content` | Delete an event |
| `update_event_data` | Update event details |

---

## License

GPL2 - See plugin header for full license details.
