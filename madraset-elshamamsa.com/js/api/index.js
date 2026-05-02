import { initializeUser, userLoggedIn } from './users.js';
import { initializeAnnouncement } from './announcements.js';

await initializeUser();
//console.log(userLoggedIn);

initializeAnnouncement();