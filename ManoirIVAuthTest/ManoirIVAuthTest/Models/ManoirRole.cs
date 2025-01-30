using Microsoft.AspNetCore.Identity;

namespace ManoirIVAuthTest.Models
{
    public class ManoirRole : IdentityRole
    {
        public string DescriptionCourte { get; set; }
        public string DescriptionLongue { get; set; }
        public bool IsSysAdmin { get; set; }
        public bool IsActive { get; set; }
        public bool IsPosteRole { get; set; }
        public bool IsExplicitRole { get; set; }
        public DateTime DtCreated { get; set; }
        public DateTime DtUpdated { get; set; }
        public string CreatedBy { get; set; }
    }
}
