# Meet Hour Video Conference for WordPress

Schedule Meet Hour meetings from wp-admin, keep them as WordPress posts, embed meetings and recordings in any post or page
with a shortcode, and sync your Meet Hour contacts with WordPress users. The plugin calls the Meet Hour API through the
[Meet Hour PHP SDK](https://github.com/v-empower/MeetHour-PHP-SDK).

Description
-----------

Discover the power of video conferencing with Meet Hour. Learn what video conferencing is, explore its diverse applications across industries, and find out why Meet Hour stands out as your preferred choice. Explore key features, reliability, and seamless integration options for your technology stacks. Join the future of remote collaboration with Meet Hour.

Requirements
------------

1. A Meet Hour account on the Developer plan or higher ([sign up](https://meethour.io)).
2. WordPress 5.0 or later.
3. PHP 8.2 or later: the Composer packages pinned in `composer.lock` (Illuminate 11, Carbon) need it.
4. The plugin: [meethour-video-conference.zip](http://repo.meethour.io/landing/wordpress-plugin/meethour-video-conference.zip), or install it from the WordPress plugin directory.

To install from this repository instead, copy it to `wp-content/plugins/meethour` and run `composer install --no-dev` in that folder (`vendor/` is not committed).

Getting Started
---------------

### 1\. Activate the Plugin and Generate an Access Token

After activating the plugin, open the [Meet Hour Developer Portal](https://portal.meethour.io/customer/developers) (Developer plan or higher).

*   **Find your credentials**: in **Developers**, copy your **Client ID**, **Client Secret** and **API Key**.

*   **Configure the plugin**: in wp-admin, open **Meet Hour** (the **Settings** tab) and fill in:

    *   **Client ID**, **Client Secret** and **API Key**.

    *   **Username (Email)** and **Password** of your Meet Hour account.

    *   **Owners**: the WordPress user who owns the meetings. This user joins meetings as the organizer (moderator) and is the organizer on calendar invites.

    *   Click **Generate Access Token**.

*   **Unlock features**: once the access token is shown, the **Quick Meeting**, **Schedule Meeting**, **Meetings** and **Recordings** menus appear under **Meet Hour**. The **Documentation** tab next to **Settings** repeats this guide, and **Reset Plugin** removes the saved credentials, the access token and the **Meet Hour** role.

![Settings: credentials and access token](/assets/meethour_settings_screenshot.png)


* * *

User Management
---------------

### 2\. Sync and Manage Users

With the plugin activated, the **Users** screen in WordPress has a **Fetch Meet Hour Contacts** button and a **Meethour ID** column.

*   **Fetch Meet Hour Contacts**: imports your Meet Hour contacts as WordPress users with the **Meet Hour** role (existing users with the same email are linked instead).

*   **Two-way synchronization**:

    *   A new WordPress user is also added as a contact in Meet Hour, and gets a **Meethour ID**.

    *   Profile changes (name, email) of a user with a **Meethour ID** are sent to Meet Hour.

    ![Users with the Fetch Meet Hour Contacts button](/assets/meethour_users_page.png)

*   **Deleting users**:

    *   When you delete a user with the **Meet Hour** role, tick **I Agree to delete these users from the Meet Hour Portal as well** to remove the contact from Meet Hour too.

     ![Delete Users with the Meet Hour option](/assets/meethour_delete_user_page.png)

* * *

Meetings
--------

### 3\. Quick Meeting

**Meet Hour > Quick Meeting** creates a meeting that starts now.

*   Enter a **Meeting Name** and **Meeting Passcode**, then click **Create Quick Meeting**.

     ![Quick Meeting form](/assets/meethour_instant_meeting_screenshot.png)

*   The meeting link is shown at the top. **Copy Meeting Link** copies it, and **Copy Shortcode** copies a shortcode that embeds the meeting in any post or page.

     ![Quick Meeting created](/assets/meethour_quick_meeting_page.png)


### 4\. Schedule Meeting

**Meet Hour > Schedule Meeting** opens the meeting editor. Each meeting is a WordPress post.

*   **Setting up a meeting**:

    *   Enter the meeting name as the title, then fill in **Meeting Details**: passcode, description, date, time, duration, timezone, attendees (your WordPress users), moderators, instructions, general and moderator options, sound controls and **Send Calendar Invite**.

     ![Meeting Details](/assets/meethour_schedule_meeting_screenshot.png)

*   **Scheduling**:

    *   Click **Schedule Meeting**. The meeting is created in Meet Hour and the post gets a permalink (`/join-meeting/<meeting id>/`).

*   **Editing**:

    *   After scheduling, the editor shows the **Meeting ID** and an **Update Meeting** button.

    *   Changes are sent to Meet Hour. The meeting link stays the same.

     ![Edit a meeting](/assets/meethour_edit_meeting_page.png)


### 5\. Manage Meetings

**Meet Hour > Meetings** lists the meetings saved in WordPress.

*   **Sync Upcoming Meetings from Meet Hour**: imports your upcoming meetings from Meet Hour, 20 per click. Click again until all are imported. Only upcoming meetings are synced.

*   **Meeting details**: **Meeting ID**, **Date & Time**, **Duration**, **Agenda**, **Shortcode**, **Meeting Link** and **External Link**.

     ![Meetings](/assets/meethour_upcomming_meetings_screenshot.png)

*   **Joining meetings**:

    *   **Meeting Link**: opens the meeting inside your WordPress site. The owner joins as the organizer and invited users join signed in.

     ![Join a meeting on the site](/assets/meethour_join_meeting_page.png)

    *   **External Link**: opens the meeting on meethour.io in a new tab.

*   **Shortcodes**: **Copy Shortcode** copies the shortcode that embeds the meeting in any post or page.

*   **Managing meetings**:

    *   **Edit**, **Move to Trash** or **Delete Permanently**.

    *   You are asked whether Meet Hour should change too: moving to trash can archive the meeting in Meet Hour, and deleting permanently can delete it there. Otherwise only the WordPress post changes.

* * *

Recordings
----------

### 6\. Manage Recordings

**Meet Hour > Recordings** lists the recordings saved in WordPress.

*   **Fetch Recordings from Meet Hour**: imports your recordings, 20 per click. Click again until all are imported.

*   **Recording details**: **Recording Name**, **Recording Date**, **Size**, **Duration**, **Shortcode**, **Link** (**View Recording**) and **Refresh Shortcode** (time left before the recording link expires, with a button to refresh it).

     ![Recordings](/assets/meethour_recordings_page.png)

*   **Viewing recordings**: **View Recording** plays the recording on your site. **Copy Shortcode** copies the shortcode that embeds it in any post or page.

*   **Deleting recordings**: when you delete a recording permanently, choose **Yes. In Meet Hour also**, **No, Only in WordPress** or **Cancel**.

     ![Delete a recording](/assets/meethour_delete_recording_confirm_box.png)

* * *

Shortcodes
----------

### 7\. Using Shortcodes

*   **For meetings**: `[meethour meeting_id="your_meeting_id"]` (optional `style="..."` sets the iframe's CSS).

*   **For recordings**: `[meethour recording_id="your_recording_id"]` (the recording's WordPress post ID, from **Copy Shortcode** on the Recordings screen).

*   **How to use**: copy the shortcode, then add a **Shortcode** block (or paste it in the classic editor) in any post or page.

     ![Adding a shortcode block](/assets/meethour_shortcode_adding.png)

* * *

### Features

*   Unlimited Meeting Duration in Free Plan  
    Enjoy endless meetings with no time restrictions in Meet Hour’s free plan, ensuring uninterrupted collaboration.
    
*   Schedule a Meeting  
    Meeting organizer can invite participants in the meeting through email or by sharing the link with the participants via WhatsApp, Slack or Teams as well.
    
*   Sync Meetings to Calendar  
    When the user schedules a meeting, it’s gets automatically attach to the Calendar of user account helping to organize & manage meetings in one place.
    
*   Meeting Prefix  
    The Meeting Prefix refers to a set of unique characters at the beginning of a meeting ID to uniquely promote your organizational initials.
    
*   Branded Conference  
    Branded Conference is a unique feature of Meet Hour where a company or individual can have a branded conference of his own. You can attach your domain or use sub domain of Meet Hour for the conference call.
    
*   Recordings  
    You can access all your recordings from the dashboard, you can play, download and share.
    
*   Live Streaming  
    You can do live streaming from Meet Hour on a platform or multiple platforms. We provide parallel live streaming for up to 3 platforms. You can live stream on YouTube, Facebook, Instagram, LinkedIn, Twitch, Custom RTMP & RTMPS and many more…
    
*   Whiteboard  
    A whiteboard is a feature for the teams to collaborate and it is a learning space where both teacher and student can write and interact with.
    
*   Screen Sharing  
    Screen sharing is a technology that allows one user to share their computer screen with others in real time.
    
*   Join from Any Device  
    In Meet Hour the users can join from anywhere web browser, desktop app, mobile app android and ios
    
*   Lobby Mode  
    Enabling Lobby mode makes the meeting more secure. It gives moderator the right to allow or reject the participants.
    
*   End-to-End Encrypted  
    All the meetings in the Meet Hour are end-to-end encrypted. It provides a high level of security and privacy
    
*   Chat with Participants  
    Meet Hour also has built-in chat provision where the participants can chat with each other, also the participants can send private messages to other participants
    
*   Virtual Background  
    The virtual background feature in Meet Hour allows users to replace their actual background with a digitally generated image.
    
*   Live pad  
    Live pad is a powerful collaborative editing tool that enables real-time document editing in Meet Hour. It facilitates seamless collaboration on the document remotely over the video conference call.
    
*   Multiple Donate Option  
    Meet Hour has integrated Donor box, Click & Pledge as the donation’s options within the conference. Fundraise via video call they can do it with the help of Meet Hour.
    
*   Share YouTube Video  
    Meet Hour allows the users to share a YouTube video without sharing their screen
    
*   Embed Meeting  
    Embed the meetings with just a line of code. This is available in the Developer plan and Enterprise plan
    
*   Contacts  
    Access detailed information about any contact you add in the Meet Hour platform
    
*   Meeting Analytics  
    Analyze your meeting data with our powerful reports built into the dashboard. Get detailed insights of meetings scheduled by you Get the data metrics like
    
*   Webinar Mode  
    Webinar Mode offers experience for hosting large-scale events with audience participation. With built-in registration system attendees can sign up before the webinar, ensuring an organized attendee list.
    
*   Voice Command  
    Use Meet Hour best in class voice command to perform specific actions within the meeting.
    
*   Manage Video Quality  
    Manually manage the video quality from low definition to high definition.
    
*   Speaker Stats  
    See the stats of the participants who have spoken for most of the time in the meeting. Check the stat live during the meeting.
    
*   Keyboard Shortcuts  
    Users can perform specific meeting actions via shortcuts of the meeting.
    
*   Raise Hand  
    A user can raise hand during the meeting if he/she wants to ask/say something while other participants are having a conversation.
    
*   Picture In Picture Mode (Pip)  
    Meet Hour allows picture in picture mode when users are sharing the screen.
    

* * *

### Use Cases

*   Video conferencing  
    Discover the power of video conferencing and learn what video conferencing is, explore its diverse applications across industries.
    
*   Live Streaming  
    Meet Hour allows you to broadcast your conferences directly to popular channels like YouTube, LinkedIn, Instagram, and Facebook, all at once.
    
*   Virtual Classrooms  
    Unlock a new dimension of education with Meet Hour. Whether you’re a school, university, corporate training center, or any organization.
    
*   Virtual Events  
    In today’s digital age, virtual events have become an integral part of businesses, educational institutions, and organizations.
    
*   Video KYC  
    Embrace the Future of Identity Verification with Video e-KYC. In a world driven by digital transformation, the need for seamless and secure verification.
    
*   Webinars  
    Meet Hour Webinars offer a simple, secure, and reliable platform for your virtual gatherings. Let’s dive into the key features that make Meet Hour Webinars.
    
*   Fundraising  
    At Meet Hour, we understand the importance of fundraising in today’s dynamic world. That’s why we’ve introduced seamless integration with – Donor box and Click pledge.

