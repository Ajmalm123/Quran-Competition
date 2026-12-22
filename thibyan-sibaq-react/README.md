# Thibyan Sibaq screen

Full-screen React slider: title (8.5 s), top three (8 s), top 50 (15 s), then back to the start.

    npm install
    npm run dev      # work on it
    npm run build    # creates dist/ for your server

To use it in your own app, copy `src/ThibyanHero.jsx`, `ThibyanHero.css`, `titleShapes.js` and `assets/`, and import the fonts as in `main.jsx`.

    <ThibyanHero participants={results} onStart={() => navigate('/quiz')} />

- `participants`: `[{ name, location, points, seconds }]`. Sorting is automatic: highest points first, then fastest time.
- `startLabel`: button text.
- Slide times: `DURATION` at the top of `ThibyanHero.jsx`.
- Left and right arrow keys, or the small diamonds, change slides by hand.
- Sama Malayalam is used if it is loaded on the page. Otherwise Anek Malayalam is used.

## Quiz flow

Start quiz > details with the on-screen keyboard > questions one by one > result > ranking list.

- **Keyboard:** the name, phone and place boxes are not real text boxes, so Android's own keyboard never opens. People type with the large keyboard on the page. Phone shows a number pad, and place suggests Kerala towns after 2 letters.
- **No touch for 60 seconds:** the screen asks "are you still there?" and returns to the slides 15 seconds later.
- **Rankings:** loaded from the server every 15 seconds, so results from other screens appear too.

## Connecting to aslamquranaward.com

All server calls are in `src/api.js`. On aslamquranaward.com it uses the live quiz. Anywhere else, including the preview, it runs a demo with the same 3 questions and keeps results in that browser.

- `GET /kiosk/api/leaderboard`: confirmed from the live site.
- `POST /kiosk/api/start` and `POST /kiosk/api/submit`: the addresses are confirmed, but the fields sent and received could not be read. Check `toStart`, `fromStart`, `toSubmit` and `fromSubmit` in `src/api.js` against your server.
- The current server seems to return the top 20 only. Ask your developer to return the top 50 for the ranking slide.
- The CSRF token is read from `window.INITIAL_DATA.csrfToken`, as on the current kiosk page, or from a `csrf-token` meta tag.

## Kiosk set-up on the touch screen

Open the page full screen so the address bar and pop-ups don't show, for example in a kiosk browser app or Chrome's "Add to Home screen" as a full-screen app. Translation is turned off in the page.
