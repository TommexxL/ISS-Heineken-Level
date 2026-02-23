const { chromium } = require('playwright');

(async () => {
    try {
        const browser = await chromium.launch({
            headless: true
        });

        const page = await browser.newPage();

        await page.goto('https://iss-mimic.github.io/Mimic/', {
            waitUntil: 'networkidle'
        });

        await page.waitForSelector('#NODE3000005');

        const value = await page.$eval(
            '#NODE3000005',
            el => el.textContent.trim()
        );

        console.log(value);

        await browser.close();
    } catch (err) {
        console.error(err);
        process.exit(1);
    }
})();