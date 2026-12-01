/// <reference types="vite/client" />
import { createInertiaApp } from "@inertiajs/react";

createInertiaApp({
    title: (title) => `MobilPro - ${title}`,
    pages: {
        path: "./pages",
        extension: ".tsx",
    },
});
