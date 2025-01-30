using Microsoft.AspNetCore.Identity;


namespace ManoirIVAuthTest.Models
{
    public class ManoirUserRole : IdentityUserRole<string>
    {
        public bool IsEmailSent { get; set; }
        public bool IsPrimary { get; set; }
        public DateTime DtCreated { get; set; }
        public DateTime DtUpdated { get; set; }
        public string CreatedBy { get; set; }
    }
}
