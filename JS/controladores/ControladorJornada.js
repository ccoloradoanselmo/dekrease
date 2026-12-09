export default class ControladorJornada 
{
    iniciar() 
    {
        let video=document.getElementById("videoJornada");

        video.addEventListener("ended", () => {
            window.location.replace("./despacho.html");
        });
    }
}