using System;
using Microsoft.AspNetCore.Identity;

public class ManoirUserClaim : IdentityUserClaim<string>
{
    public DateTime DtCreation { get; set; }
    public string CreePar { get; set; }
}
