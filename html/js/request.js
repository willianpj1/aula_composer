class Requests {
    static formData;
    /* Recebe o codigo do formulario */
    static SetForm(id) {
        const form = document.getElementById(id);
        if (!form) {
            throw new Error("formulario não encontrado!");
        }
        this.formData = new FormData(form);
        return this;
    }
    static async Post(url) {
        this.option = {
            method: 'POST',
            body: this.formData,
            mode: 'cors',
            cache: 'defult'
        };
        const response = await fetch(url, this.option);
        return response.json();
    }

}
export { Requests };