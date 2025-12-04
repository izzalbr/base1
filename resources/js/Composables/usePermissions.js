// resources/js/Composables/usePermissions.js

import { usePage } from "@inertiajs/vue3";
// ... (lógica de segurança de props)

export function usePermissions() {
    const page = usePage();
    
    const can = (permission) => {
        // ... sua lógica de verificação de permissão
        const permissions = page.props.auth?.permissions ?? []; 
        return permissions.includes(permission);
    };

    return {
        can // 💡 Retorna a função 'can'
    };
}