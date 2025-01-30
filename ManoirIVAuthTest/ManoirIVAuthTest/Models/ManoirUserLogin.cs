using Microsoft.AspNet.Identity.EntityFramework;

namespace ManoirIVAuthTest.Models
{
    public class ManoirUserLogin : IdentityUserLogin<string>
    {
        public DateTime DtCreation { get; set; }
        public string CreePar { get; set; }
    }
}
