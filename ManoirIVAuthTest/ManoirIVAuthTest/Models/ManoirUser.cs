using ManoirIVAuthTest.DataAccess.Entities;
using ManoirIVAuthTest.Models;
using Microsoft.AspNetCore.Identity;

namespace ManoirIVAuthTest.Authentication
{
    public class ManoirUser : IdentityUser
    {
        public string NameIdentifier { get; set; }
        public bool IsFromUrl { get; set; }
        public DateTime DtCreated { get; set; }
        public DateTime DtUpdated { get; set; }
        public string CreatedBy { get; set; }

    }
}
